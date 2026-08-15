<?php
header('Content-Type: text/plain');

// الفلاج بيتغير حسب الـ referer أو query param 
echo "FLAG{ssrf_lab_admin_flag_pwned_" . substr(md5("mostafa_ssrf_lab"), 0, 8) . "}";