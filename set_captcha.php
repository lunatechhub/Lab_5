<?php
session_start();
if (isset($_GET['answer'])) {
    $_SESSION['captcha_answer'] = $_GET['answer'];
}
