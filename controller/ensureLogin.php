<?php
function ensure_logged_in()
{
    session_start();

    if (!isset($_SESSION['user_id'])) {
        redirect("../../areaClienti.php", message: "You must log in before you can view that page.");
    }
}
# Redirects current page to the given URL and optionally sets flash message.
function redirect($url, $message = NULL)
{
    if ($message) {
        echo json_encode(['success' => false, 'message' => 'You must log in before you can view that page.']);

    }
    # session_write_close();
    header("Location: $url");
    die;
}


