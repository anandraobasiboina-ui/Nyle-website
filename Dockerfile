FROM wordpress:php8.3-apache

COPY --chown=www-data:www-data nyle-engineering-theme/ /usr/src/wordpress/wp-content/themes/nyle-engineering-theme/
COPY --chown=www-data:www-data nyle-engineering-core/ /usr/src/wordpress/wp-content/plugins/nyle-engineering-core/
COPY render-entrypoint.sh /usr/local/bin/render-entrypoint.sh
RUN chmod +x /usr/local/bin/render-entrypoint.sh

ENTRYPOINT ["render-entrypoint.sh"]
