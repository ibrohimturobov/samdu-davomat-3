<?php
require_once __DIR__ . '/includes/functions.php';
chiqish_qil();
session_start();
flash("Tizimdan chiqdingiz. Sessiya va kuki o'chirildi.", 'ok');
yonaltir('index.php');
