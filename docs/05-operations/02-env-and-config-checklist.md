# Environment and Config Checklist

## App Config

- `APP_NAME`
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL`
- `APP_TIMEZONE=Asia/Jakarta`

## Database Config

- `DB_CONNECTION=mysql`
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

## Session dan Cache

- session driver yang sesuai hosting sederhana
- cache driver `file`
- queue driver tidak boleh jadi dependency flow inti

## Filesystem

- upload path publik untuk produk dan banner
- permission tulis untuk upload

## Pakasir Config

- base URL API
- merchant credential
- API key atau secret
- callback URL
- mode sandbox atau production

## Operational Config

- nomor WhatsApp toko
- nama toko
- alamat outlet
- jam operasional

## Security Checklist

- debug off
- app key tersedia
- callback payment diverifikasi
- log rotation aktif
