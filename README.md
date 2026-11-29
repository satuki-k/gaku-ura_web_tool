# 學裏ライブラリ
WEB開発ツールです。フレームワークとしても使えます。主に、htmlをテンプレート化する、csrfトークンを管理する、httpレスポンスヘッダーの自動設定などの機能があります。

公開ディレクトリ以外に権限がなくても、PHPさえ動くならどんなサーバーでも使える！(.htaccessが有効なものを推奨)

gaku-ura9.8.22から、初期ページに各種ライブラリの説明書を追加しました。

gaku-ura9.9.0から、perl版も選択できます。


### 推奨するphp.ini
php.iniを編集出来る場合は、以下の値に変更が推奨されます。

```
[PHP]
default_charset = UTF-8
display_errors = Off
allow_url_fopen = Off
allow_url_include = Off
file_uploads = On
post_max_size = 1G
upload_max_filesize = 1G
max_file_uploads = 500
short_open_tag = Off
expose_php = Off
log_errors = On

[Session]
session.save_path = "WEBアクセス不能なフォルダの絶対パス(その権限が無い場合は設定しない)"
session.use_cookies = 1
session.use_only_cookies = 0
session.name = SID
session.auto_start = 0
session.cookie_lifetime = 999999
session.cookie_path = /
session.serialize_handler = php
session.use_trans_sid = 1
session.trans_sid_tags = "form="
session.gc_maxlifetime = 86400
;以下3つは特に重要
session.use_strict_mode = 1
session.cookie_httponly = 1
session.cookie_samesite = "Strict"

[Date]
date.timezone = "Asia/Tokyo"

phar.readonly = Off
```

## 外部ライブラリ
### CDN
* ACE editor
ファイル編集機能に使用を選択できます。
website: https://ace.c9.io/
github: https://github.com/ajaxorg/ace

### ダウンロード

