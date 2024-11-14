# Usa la imagen oficial de MySQL
FROM mysql:latest

# Copia el archivo de configuración "my.conf" a "/etc/mysql/conf.d"
COPY my.cnf /etc/mysql/conf.d/my.cnf

# Ajusta los permisos del archivo de configuración
RUN chmod 644 /etc/mysql/conf.d/my.cnf

# Expone el puerto predeterminado de MySQL (3306)
EXPOSE 3306

# Inicia el servicio de MySQL
CMD ["mysqld"]
