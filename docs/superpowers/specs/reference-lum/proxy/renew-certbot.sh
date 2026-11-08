 #!/bin/bash

# Fichier de log unique
LOG_FILE="/home/mehdi/logs/certbot-renew.log"
TIMESTAMP=$(date "+%Y-%m-%d %H:%M:%S")

echo "[$TIMESTAMP] 🚀 Lancement du renouvellement des certificats..." >> "$LOG_FILE"

# Exécuter certbot et capturer la sortie
RENEW_OUTPUT=$(docker compose -f /var/www/proxy/docker-compose.yaml run --rm certbot renew 2>&1)
RENEW_STATUS=$?

# Écrire la sortie dans le log
echo "$RENEW_OUTPUT" >> "$LOG_FILE"

# Vérifier si aucun certificat n'a été renouvelé
if echo "$RENEW_OUTPUT" | grep -q "No renewals were attempted"; then
    echo "[$TIMESTAMP] 🔍 Aucun certificat à renouveler. Aucune action supplémentaire." >> "$LOG_FILE"
    exit 0
fi

# Vérification du statut de la commande certbot
if [ $RENEW_STATUS -ne 0 ]; then
    echo "[$TIMESTAMP] ❌ Échec du renouvellement des certificats (code $RENEW_STATUS)." >> "$LOG_FILE"
    exit 1
fi

# Redémarrage du proxy
echo "[$TIMESTAMP] 🔄 Certificats renouvelés. Redémarrage du proxy..." >> "$LOG_FILE"

docker compose -f /var/www/proxy/docker-compose.yaml restart proxy >> "$LOG_FILE" 2>&1
RESTART_STATUS=$?

if [ $RESTART_STATUS -eq 0 ]; then
    echo "[$TIMESTAMP] ✅ Proxy redémarré avec succès." >> "$LOG_FILE"
else
    echo "[$TIMESTAMP] ❌ Échec du redémarrage du proxy (code $RESTART_STATUS)." >> "$LOG_FILE"
    exit 2
fi

