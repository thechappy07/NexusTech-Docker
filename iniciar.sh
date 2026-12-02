#!/bin/sh
set -eu

if [ "$RENDER" = "true" ]; then
    install -o root -g www-data -m 640 \
        /etc/secrets/nexustech.htpasswd \
        /etc/apache2/nexustech.htpasswd

    install -o root -g www-data -m 640 \
        /etc/secrets/ca.pem \
        /etc/apache2/aiven-ca.pem
fi

exec apache2-foreground
