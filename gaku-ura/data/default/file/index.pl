#!/usr/bin/env perl
sub GKR_DIR(){'{GKR_DIR}gaku-ura'}#*d_rootまで遡る
BEGIN{push @INC,GKR_DIR.'/conf',GKR_DIR.'/main'}
use {DIRNAME};#gaku-ura/main/{DIRNAME}.pmを使う場合
gMain(GKR_DIR);#自動的にmain関数を実行(fastcgi対応)
