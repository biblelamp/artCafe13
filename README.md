# artCafe 13
Разработка вебсайта artcafe13.cz

## Базовая настройка веб-сервера

### Установка Firewall

```bash
# Проверить, установлен ли firewalld
sudo systemctl status firewalld

# Если не установлен или неактивен — устанавливаем
sudo dnf install firewalld -y

# Включаем и запускаем
sudo systemctl enable --now firewalld

# Проверяем статус
sudo systemctl status firewalld
```
### Настройка Firewall

```bash
sudo firewall-cmd --permanent --add-service={http,https,ssh}
sudo firewall-cmd --reload
sudo firewall-cmd --list-all
```