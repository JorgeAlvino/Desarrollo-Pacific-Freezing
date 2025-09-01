FECHA_ACTUAL=`date +%Y-%m-%d`
HORA_ACTUAL=`date +%H:%M`
ARCH_RESP=$FECHA_ACTUAL-$HORA_ACTUAL

mysqldump --opt --password=fO9@bO8!hZ8& --user=backup erpproduccion | gzip > /mnt/MYSQLBKP/masterbkp_$ARCH_RESP.sql.gz
