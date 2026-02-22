#!/bin/bash

SEUIL=80
USAGE=$(df / | tail -1 | awk '{print $5}' | sed 's/%//')

if [ "$USAGE" -ge "$SEUIL" ]; then
    echo "⚠️ ALERTE : L'espace disque est à ${USAGE}% (seuil ${SEUIL}%)"
else
    echo "✅ OK : L'espace disque est à ${USAGE}%"
fi
