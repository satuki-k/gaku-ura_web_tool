use GakuUra;#標準
#use GakuUraUser;#ユーザー情報
sub main{
	my ($gkr_dir,@args) = @_;
	GakuUra::GakuUra($gkr_dir);
	return 0 if EXITED;
	GakuUra::content_type('text/html');

	return 0;
}
1;
__END__
