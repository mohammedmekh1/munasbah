# دليل النشر والتوزيع - Invitation Manager Pro

هذا الدليل مخصص لمدراء الأنظمة والمطورين الذين يرغبون في نشر الإضافة على خوادم الإنتاج أو توزيعها للعملاء.

## إعداد بيئة الإنتاج

### متطلبات الخادم

**المواصفات الدنيا:**
- المعالج: 2 نواة
- الذاكرة: 4GB RAM
- التخزين: 20GB SSD
- النطاق الترددي: 100Mbps

**المواصفات الموصى بها:**
- المعالج: 4+ نواة
- الذاكرة: 8GB+ RAM
- التخزين: 50GB+ SSD
- النطاق الترددي: 1Gbps

### إعداد الخادم

#### تحديث النظام
```bash
# Ubuntu/Debian
sudo apt update && sudo apt upgrade -y

# CentOS/RHEL
sudo yum update -y
```

#### تثبيت المتطلبات الأساسية
```bash
# تثبيت Apache/Nginx
sudo apt install apache2 -y
# أو
sudo apt install nginx -y

# تثبيت PHP 8.0+
sudo apt install php8.0 php8.0-fpm php8.0-mysql php8.0-gd php8.0-curl php8.0-mbstring php8.0-zip php8.0-xml -y

# تثبيت MySQL
sudo apt install mysql-server -y

# تثبيت أدوات إضافية
sudo apt install unzip wget curl git -y
```

#### إعداد قاعدة البيانات
```sql
-- إنشاء قاعدة بيانات
CREATE DATABASE invitation_manager_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- إنشاء مستخدم
CREATE USER 'impro_user'@'localhost' IDENTIFIED BY 'strong_password_here';

-- منح الصلاحيات
GRANT ALL PRIVILEGES ON invitation_manager_db.* TO 'impro_user'@'localhost';
FLUSH PRIVILEGES;
```

#### إعداد PHP
```ini
; في ملف php.ini
memory_limit = 256M
upload_max_filesize = 32M
post_max_size = 32M
max_execution_time = 300
max_input_vars = 3000
date.timezone = Asia/Riyadh

; إعدادات الأمان
expose_php = Off
display_errors = Off
log_errors = On
error_log = /var/log/php_errors.log
```

### إعداد خادم الويب

#### Apache
```apache
<VirtualHost *:80>
    ServerName your-domain.com
    DocumentRoot /var/www/html/your-site
    
    <Directory /var/www/html/your-site>
        AllowOverride All
        Require all granted
    </Directory>
    
    # إعدادات الأمان
    <Files "wp-config.php">
        Require all denied
    </Files>
    
    <Files ~ "\.php$">
        Require all granted
    </Files>
    
    # ضغط الملفات
    LoadModule deflate_module modules/mod_deflate.so
    <Location />
        SetOutputFilter DEFLATE
        SetEnvIfNoCase Request_URI \
            \.(?:gif|jpe?g|png)$ no-gzip dont-vary
        SetEnvIfNoCase Request_URI \
            \.(?:exe|t?gz|zip|bz2|sit|rar)$ no-gzip dont-vary
    </Location>
    
    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```

#### Nginx
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/html/your-site;
    index index.php index.html;
    
    # إعدادات الأمان
    location ~ /\.ht {
        deny all;
    }
    
    location = /wp-config.php {
        deny all;
    }
    
    # معالجة ملفات PHP
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    # ضغط الملفات
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml text/javascript application/javascript application/xml+rss application/json;
    
    # تخزين مؤقت للملفات الثابتة
    location ~* \.(jpg|jpeg|png|gif|ico|css|js)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

## نشر الإضافة

### الطريقة الأولى: النشر اليدوي

```bash
# تحميل ملفات ووردبريس
cd /var/www/html
wget https://wordpress.org/latest.tar.gz
tar -xzf latest.tar.gz
mv wordpress your-site
cd your-site

# تعيين الصلاحيات
sudo chown -R www-data:www-data .
sudo find . -type d -exec chmod 755 {} \;
sudo find . -type f -exec chmod 644 {} \;

# رفع الإضافة
cd wp-content/plugins
wget https://your-server.com/invitation-manager-pro-v1.0.0.tar.gz
tar -xzf invitation-manager-pro-v1.0.0.tar.gz
rm invitation-manager-pro-v1.0.0.tar.gz

# تعيين الصلاحيات للإضافة
sudo chown -R www-data:www-data invitation-manager-pro
sudo find invitation-manager-pro -type d -exec chmod 755 {} \;
sudo find invitation-manager-pro -type f -exec chmod 644 {} \;
```

### الطريقة الثانية: النشر التلقائي

```bash
#!/bin/bash
# ملف: deploy.sh

# متغيرات الإعداد
SITE_PATH="/var/www/html/your-site"
PLUGIN_NAME="invitation-manager-pro"
PLUGIN_VERSION="1.0.0"
BACKUP_PATH="/backups"

# إنشاء نسخة احتياطية
echo "إنشاء نسخة احتياطية..."
mkdir -p $BACKUP_PATH
tar -czf $BACKUP_PATH/backup-$(date +%Y%m%d-%H%M%S).tar.gz $SITE_PATH

# تحميل الإضافة الجديدة
echo "تحميل الإضافة الجديدة..."
cd $SITE_PATH/wp-content/plugins
wget https://releases.example.com/$PLUGIN_NAME-v$PLUGIN_VERSION.tar.gz

# إزالة الإصدار القديم
if [ -d "$PLUGIN_NAME" ]; then
    echo "إزالة الإصدار القديم..."
    rm -rf $PLUGIN_NAME
fi

# فك ضغط الإصدار الجديد
echo "تثبيت الإصدار الجديد..."
tar -xzf $PLUGIN_NAME-v$PLUGIN_VERSION.tar.gz
rm $PLUGIN_NAME-v$PLUGIN_VERSION.tar.gz

# تعيين الصلاحيات
echo "تعيين الصلاحيات..."
chown -R www-data:www-data $PLUGIN_NAME
find $PLUGIN_NAME -type d -exec chmod 755 {} \;
find $PLUGIN_NAME -type f -exec chmod 644 {} \;

# تشغيل الترحيل
echo "تشغيل ترحيل قاعدة البيانات..."
cd $SITE_PATH
wp plugin activate $PLUGIN_NAME --allow-root

echo "تم النشر بنجاح!"
```

### الطريقة الثالثة: النشر باستخدام Docker

```dockerfile
# Dockerfile
FROM wordpress:latest

# تثبيت أدوات إضافية
RUN apt-get update && apt-get install -y \
    wget \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# نسخ الإضافة
COPY invitation-manager-pro /var/www/html/wp-content/plugins/invitation-manager-pro

# تعيين الصلاحيات
RUN chown -R www-data:www-data /var/www/html/wp-content/plugins/invitation-manager-pro

# إعدادات PHP المخصصة
COPY php.ini /usr/local/etc/php/conf.d/custom.ini

EXPOSE 80
```

```yaml
# docker-compose.yml
version: '3.8'

services:
  wordpress:
    build: .
    ports:
      - "80:80"
    environment:
      WORDPRESS_DB_HOST: db
      WORDPRESS_DB_USER: wordpress
      WORDPRESS_DB_PASSWORD: wordpress_password
      WORDPRESS_DB_NAME: wordpress
    volumes:
      - wordpress_data:/var/www/html
    depends_on:
      - db

  db:
    image: mysql:8.0
    environment:
      MYSQL_DATABASE: wordpress
      MYSQL_USER: wordpress
      MYSQL_PASSWORD: wordpress_password
      MYSQL_ROOT_PASSWORD: root_password
    volumes:
      - db_data:/var/lib/mysql

volumes:
  wordpress_data:
  db_data:
```

## إعداد الأمان

### SSL/TLS
```bash
# تثبيت Certbot
sudo apt install certbot python3-certbot-apache -y

# الحصول على شهادة SSL
sudo certbot --apache -d your-domain.com

# تجديد تلقائي
echo "0 12 * * * /usr/bin/certbot renew --quiet" | sudo crontab -
```

### جدار الحماية
```bash
# تفعيل UFW
sudo ufw enable

# السماح بالخدمات الأساسية
sudo ufw allow ssh
sudo ufw allow http
sudo ufw allow https

# حظر الوصول المباشر لملفات PHP
sudo ufw deny from any to any port 80 proto tcp match comment "Block direct PHP access"
```

### حماية ووردبريس
```apache
# في ملف .htaccess
# حماية wp-config.php
<Files wp-config.php>
    Order allow,deny
    Deny from all
</Files>

# حماية مجلد wp-admin
<Directory "/var/www/html/wp-admin">
    AuthType Basic
    AuthName "Admin Area"
    AuthUserFile /etc/apache2/.htpasswd
    Require valid-user
</Directory>

# منع تنفيذ PHP في مجلد الرفع
<Directory "/var/www/html/wp-content/uploads">
    <Files "*.php">
        Order allow,deny
        Deny from all
    </Files>
</Directory>
```

## مراقبة الأداء

### إعداد المراقبة
```bash
# تثبيت أدوات المراقبة
sudo apt install htop iotop nethogs -y

# مراقبة سجلات Apache
sudo tail -f /var/log/apache2/access.log

# مراقبة سجلات PHP
sudo tail -f /var/log/php_errors.log

# مراقبة استخدام الموارد
htop
```

### إعداد التنبيهات
```bash
#!/bin/bash
# ملف: monitor.sh

# فحص استخدام المعالج
CPU_USAGE=$(top -bn1 | grep "Cpu(s)" | awk '{print $2}' | awk -F'%' '{print $1}')
if (( $(echo "$CPU_USAGE > 80" | bc -l) )); then
    echo "تحذير: استخدام المعالج عالي: $CPU_USAGE%" | mail -s "تنبيه الخادم" admin@example.com
fi

# فحص استخدام الذاكرة
MEM_USAGE=$(free | grep Mem | awk '{printf("%.2f", $3/$2 * 100.0)}')
if (( $(echo "$MEM_USAGE > 80" | bc -l) )); then
    echo "تحذير: استخدام الذاكرة عالي: $MEM_USAGE%" | mail -s "تنبيه الخادم" admin@example.com
fi

# فحص مساحة القرص
DISK_USAGE=$(df -h | awk '$NF=="/"{printf "%s", $5}' | sed 's/%//')
if [ $DISK_USAGE -gt 80 ]; then
    echo "تحذير: مساحة القرص منخفضة: $DISK_USAGE%" | mail -s "تنبيه الخادم" admin@example.com
fi
```

## النسخ الاحتياطي

### نسخ احتياطي تلقائي
```bash
#!/bin/bash
# ملف: backup.sh

BACKUP_DIR="/backups"
SITE_DIR="/var/www/html/your-site"
DB_NAME="wordpress"
DB_USER="wordpress"
DB_PASS="wordpress_password"
DATE=$(date +%Y%m%d-%H%M%S)

# إنشاء مجلد النسخ الاحتياطية
mkdir -p $BACKUP_DIR

# نسخ احتياطي لقاعدة البيانات
mysqldump -u$DB_USER -p$DB_PASS $DB_NAME > $BACKUP_DIR/db-$DATE.sql

# نسخ احتياطي للملفات
tar -czf $BACKUP_DIR/files-$DATE.tar.gz $SITE_DIR

# ضغط النسخة الاحتياطية
tar -czf $BACKUP_DIR/full-backup-$DATE.tar.gz $BACKUP_DIR/db-$DATE.sql $BACKUP_DIR/files-$DATE.tar.gz

# حذف الملفات المؤقتة
rm $BACKUP_DIR/db-$DATE.sql $BACKUP_DIR/files-$DATE.tar.gz

# حذف النسخ القديمة (أكثر من 30 يوم)
find $BACKUP_DIR -name "full-backup-*.tar.gz" -mtime +30 -delete

echo "تم إنشاء النسخة الاحتياطية: full-backup-$DATE.tar.gz"
```

### جدولة النسخ الاحتياطية
```bash
# إضافة إلى crontab
# نسخة احتياطية يومية في الساعة 2 صباحاً
0 2 * * * /path/to/backup.sh

# نسخة احتياطية أسبوعية في يوم الأحد
0 3 * * 0 /path/to/weekly-backup.sh
```

## التحديث والصيانة

### تحديث الإضافة
```bash
#!/bin/bash
# ملف: update.sh

PLUGIN_DIR="/var/www/html/your-site/wp-content/plugins/invitation-manager-pro"
NEW_VERSION_URL="https://releases.example.com/invitation-manager-pro-latest.tar.gz"

# إنشاء نسخة احتياطية
echo "إنشاء نسخة احتياطية..."
cp -r $PLUGIN_DIR $PLUGIN_DIR.backup

# تحميل الإصدار الجديد
echo "تحميل الإصدار الجديد..."
cd /tmp
wget $NEW_VERSION_URL -O invitation-manager-pro-latest.tar.gz

# فك الضغط
tar -xzf invitation-manager-pro-latest.tar.gz

# نسخ الملفات الجديدة
echo "تحديث الملفات..."
rsync -av invitation-manager-pro/ $PLUGIN_DIR/

# تنظيف الملفات المؤقتة
rm -rf invitation-manager-pro invitation-manager-pro-latest.tar.gz

# تشغيل الترحيل
echo "تشغيل ترحيل قاعدة البيانات..."
cd /var/www/html/your-site
wp plugin deactivate invitation-manager-pro --allow-root
wp plugin activate invitation-manager-pro --allow-root

echo "تم التحديث بنجاح!"
```

### صيانة دورية
```bash
#!/bin/bash
# ملف: maintenance.sh

# تنظيف ملفات السجلات القديمة
find /var/log -name "*.log" -mtime +30 -delete

# تحسين قاعدة البيانات
mysqlcheck -u root -p --auto-repair --optimize --all-databases

# تنظيف التخزين المؤقت
rm -rf /var/www/html/your-site/wp-content/cache/*

# تحديث ووردبريس
cd /var/www/html/your-site
wp core update --allow-root
wp plugin update --all --allow-root
wp theme update --all --allow-root

echo "تم إجراء الصيانة الدورية"
```

## استكشاف الأخطاء

### مشاكل شائعة

#### خطأ 500 Internal Server Error
```bash
# فحص سجلات الأخطاء
sudo tail -f /var/log/apache2/error.log
sudo tail -f /var/log/php_errors.log

# فحص صلاحيات الملفات
ls -la /var/www/html/your-site/wp-content/plugins/invitation-manager-pro/

# إعادة تعيين الصلاحيات
sudo chown -R www-data:www-data /var/www/html/your-site/
sudo find /var/www/html/your-site/ -type d -exec chmod 755 {} \;
sudo find /var/www/html/your-site/ -type f -exec chmod 644 {} \;
```

#### مشاكل قاعدة البيانات
```sql
-- فحص حالة الجداول
CHECK TABLE wp_impro_events;
CHECK TABLE wp_impro_guests;
CHECK TABLE wp_impro_invitations;
CHECK TABLE wp_impro_rsvps;

-- إصلاح الجداول التالفة
REPAIR TABLE wp_impro_events;
REPAIR TABLE wp_impro_guests;
REPAIR TABLE wp_impro_invitations;
REPAIR TABLE wp_impro_rsvps;

-- تحسين الجداول
OPTIMIZE TABLE wp_impro_events;
OPTIMIZE TABLE wp_impro_guests;
OPTIMIZE TABLE wp_impro_invitations;
OPTIMIZE TABLE wp_impro_rsvps;
```

#### مشاكل الأداء
```bash
# فحص استخدام الموارد
top -p $(pgrep -d',' apache2)
iostat -x 1

# فحص الاستعلامات البطيئة
sudo tail -f /var/log/mysql/mysql-slow.log

# تفعيل التخزين المؤقت
echo "extension=opcache.so" >> /etc/php/8.0/apache2/php.ini
echo "opcache.enable=1" >> /etc/php/8.0/apache2/php.ini
echo "opcache.memory_consumption=128" >> /etc/php/8.0/apache2/php.ini
```

## الأمان المتقدم

### حماية من الهجمات
```bash
# تثبيت Fail2Ban
sudo apt install fail2ban -y

# إعداد Fail2Ban لووردبريس
cat > /etc/fail2ban/filter.d/wordpress.conf << EOF
[Definition]
failregex = ^<HOST> .* "POST .*wp-login.php
            ^<HOST> .* "POST .*xmlrpc.php
ignoreregex =
EOF

cat > /etc/fail2ban/jail.d/wordpress.conf << EOF
[wordpress]
enabled = true
filter = wordpress
logpath = /var/log/apache2/access.log
maxretry = 3
bantime = 3600
findtime = 600
EOF

sudo systemctl restart fail2ban
```

### مراقبة الأمان
```bash
#!/bin/bash
# ملف: security-check.sh

# فحص الملفات المشبوهة
find /var/www/html -name "*.php" -exec grep -l "eval\|base64_decode\|gzinflate" {} \;

# فحص صلاحيات الملفات
find /var/www/html -type f -perm 777

# فحص المستخدمين المشبوهين في ووردبريس
mysql -u root -p -e "SELECT user_login, user_email FROM wp_users WHERE user_login NOT IN ('admin', 'expected_user');"

# فحص الإضافات غير المعروفة
ls -la /var/www/html/wp-content/plugins/ | grep -v invitation-manager-pro
```

## التوزيع للعملاء

### إعداد حزمة التوزيع
```bash
#!/bin/bash
# ملف: package.sh

VERSION="1.0.0"
PACKAGE_NAME="invitation-manager-pro-v$VERSION"

# إنشاء مجلد التوزيع
mkdir -p dist/$PACKAGE_NAME

# نسخ الملفات المطلوبة
cp -r invitation-manager-pro/* dist/$PACKAGE_NAME/
cp README.md dist/$PACKAGE_NAME/
cp INSTALLATION.md dist/$PACKAGE_NAME/
cp CHANGELOG.md dist/$PACKAGE_NAME/

# إزالة ملفات التطوير
rm -rf dist/$PACKAGE_NAME/.git
rm -rf dist/$PACKAGE_NAME/tests
rm -rf dist/$PACKAGE_NAME/node_modules

# إنشاء ملف مضغوط
cd dist
zip -r $PACKAGE_NAME.zip $PACKAGE_NAME/
tar -czf $PACKAGE_NAME.tar.gz $PACKAGE_NAME/

echo "تم إنشاء حزمة التوزيع: $PACKAGE_NAME"
```

### دليل التثبيت للعملاء
```markdown
# دليل التثبيت السريع

## الخطوات الأساسية

1. تحميل الملف المضغوط
2. رفع الملف عبر لوحة تحكم ووردبريس
3. تفعيل الإضافة
4. اتباع معالج الإعداد الأولي

## الدعم الفني

- البريد الإلكتروني: support@example.com
- الهاتف: +966-XX-XXX-XXXX
- الموقع: https://support.example.com
```

---

هذا الدليل يوفر إرشادات شاملة لنشر الإضافة في بيئات الإنتاج المختلفة. للحصول على مساعدة إضافية، يرجى التواصل مع فريق الدعم الفني.

