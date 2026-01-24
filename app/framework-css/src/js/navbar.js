document.addEventListener("DOMContentLoaded", function () {

    // ==========================
    // MENU MOBILE TOGGLE (EXISTING)
    // ==========================
    document.querySelectorAll(".navbar__button").forEach(function (elem) {
        elem.addEventListener("click", function () {

            const ul = elem.parentElement.querySelector("ul");
            if (!ul) return;

            if (!ul.classList.contains("active")) {
                ul.classList.add("active");
                ul.style.height = ul.scrollHeight + "px";
            } else {
                ul.classList.remove("active");
                ul.style.height = 0;
            }
        });
    });

    // ==========================
    // INSERT LOGOUT NEXT TO "ADD A MEMBER"
    // ==========================
    if (document.querySelector(".logout-btn")) return;

    const addMemberBtn = document.querySelector(
        '.side-bar--right .side-bar__content a.button.button--primary'
    );

    if (!addMemberBtn) {
        console.warn("Add a member button not found");
        return;
    }

    // Create logout button
    const logoutBtn = document.createElement("a");
    logoutBtn.href = "/logout";
    logoutBtn.className = "button button--danger logout-btn";
    logoutBtn.textContent = "🚪 Logout";

    // Insert after Add a member button
    addMemberBtn.insertAdjacentElement("afterend", logoutBtn);
});
