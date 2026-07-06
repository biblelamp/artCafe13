# artCafe 13
Разработка вебсайта artcafe13.cz

## Базовая настройка веб-сервера

### Установка файрволла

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
