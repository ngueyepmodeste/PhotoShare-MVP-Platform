<?php
namespace App\Services;

use Core\QueryBuilder;

class ImageService {

    private QueryBuilder $query;

    public function __construct() {
        $this->query = new QueryBuilder();
    }

    /* ============================
       DYNAMIC UPLOAD ROOT
    ============================ */
    private static function uploadRoot(): string
    {
        $path = getenv('UPLOAD_PATH') ?: '/home/php/uploads';

        $path = rtrim($path, '/');

        if (!is_dir($path)) {
            if (!mkdir($path, 0777, true) && !is_dir($path)) {
                throw new \Exception("Impossible de créer le dossier upload : " . $path);
            }
        }

        return $path;
    }

    /* ============================
       NORMALIZE SUB PATH
       (prevent uploads/uploads bug)
    ============================ */
    private static function normalizeSubPath(string $path): string
    {
        $path = trim($path, '/');
        $path = preg_replace('#^uploads/#', '', $path);
        return $path;
    }

    /* ============================
       SERVE IMAGE (GENERIC)
    ============================ */
    public static function serve($imagePath) {

        $relativePath = self::normalizeSubPath($imagePath);
        $absolutePath = self::uploadRoot() . '/' . $relativePath;

        if (!file_exists($absolutePath)) {
            throw new \Exception("Fichier non trouvé : " . $absolutePath);
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $absolutePath);
        finfo_close($finfo);

        header("Content-Type: " . $mimeType);
        header("Cache-Control: private, max-age=3600");
        readfile($absolutePath);
        exit;
    }

    /* ============================
       SERVE USER PROFILE PICTURE
    ============================ */
    public function serveUserPicture(int $userId) {

        $query = new QueryBuilder;
        $response = $query
            ->select()
            ->from("users")
            ->where("id","=", $userId)
            ->fetch();

        if (!$response || empty($response["profile_picture"])) {
            throw new \Exception("Image utilisateur introuvable");
        }

        $relativePath = self::normalizeSubPath($response["profile_picture"]);
        $absolutePath = self::uploadRoot() . '/' . $relativePath;

        if (!file_exists($absolutePath)) {
            throw new \Exception("Fichier non trouvé : " . $absolutePath);
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $absolutePath);
        finfo_close($finfo);

        header("Content-Type: " . $mimeType);
        header("Cache-Control: private, max-age=3600");
        readfile($absolutePath);
        exit;
    }

    /* ============================
       UPLOAD IMAGE
    ============================ */
    public static function uploadPhoto($file, $uploadDir): ?string
    {
        $subDir = self::normalizeSubPath($uploadDir);
        $uploadDir = self::uploadRoot() . '/' . $subDir . '/';

        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true) && !is_dir($uploadDir)) {
                throw new \Exception("Impossible de créer le dossier : " . $uploadDir);
            }
        }

        // Secure filename
        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($file['name']));
        $filename = uniqid('', true) . "_" . $safeName;
        $uploadPath = $uploadDir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            throw new \Exception("Erreur lors de l'upload du fichier");
        }

        // Path stored in database (public path)
        return '/uploads/' . $subDir . '/' . $filename;
    }

    /* ============================
       DELETE IMAGE
    ============================ */
    public static function delete($imagePath) {

        $relativePath = self::normalizeSubPath($imagePath);
        $absolutePath = self::uploadRoot() . '/' . $relativePath;

        if (file_exists($absolutePath)) {
            unlink($absolutePath);
        } else {
            throw new \Exception("Fichier non trouvé");
        }
    }

    /* ============================
       BUSINESS METHODS
    ============================ */
    public function getGroupImages($groupId, $userId) {
        return $this->query
            ->select(['images.*', 'users.username as uploaded_by_username'])
            ->from('images')
            ->join('users', 'users.id', '=', 'images.uploaded_by')
            ->join('group_members', 'group_members.group_id', '=', 'images.group_id')
            ->where('images.group_id', '=', $groupId)
            ->andWhere('group_members.user_id', '=', $userId)
            ->fetchAll();
    }

    public function getImage($imageId) {
        return $this->query
            ->select()
            ->from('images')
            ->where('id', '=', $imageId)
            ->fetch();
    }
}
