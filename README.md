# Student Hope — Custom WordPress Theme

A fully custom, bilingual (English / বাংলা) WordPress theme for the **Student Hope Foundation**, a non-profit supporting underprivileged school students in Bangladesh.

## Stack

- **WordPress** 6.4+ · **PHP** 8.1+ · **MySQL** 8+
- **Custom fields:** OpenFields (free, ACF-compatible)
- **Bilingual:** Multilify (free, GPL-2.0)
- **Payments:** PortPos / PortWallet (official PHP SDK)
- **Email:** FluentSMTP
- **Cache:** Cache Rocket
- **Development:** Local by Flywheel

## Requirements

| Tool | Version |
|---|---|
| PHP | 8.1 or newer |
| WordPress | 6.4 or newer |
| Composer | 2.x (for PortWallet SDK) |
| MySQL | 8.0 or newer |

## Installation

### 1. Clone into your Local site

```bash
cd wp-content/themes/
git clone <your-repo-url> student-hope
cd student-hope
composer install