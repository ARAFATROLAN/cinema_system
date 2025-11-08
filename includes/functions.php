<?php
function generateToken() {
  return "CINE-" . date("Ymd") . "-" . strtoupper(substr(md5(uniqid()), 0, 6));
}
?>
