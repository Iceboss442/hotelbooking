<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

if (!is_post() || !csrf_check()) {
    flash('error', 'Invalid request.');
    redirect('/search.php');
}

$hotelId  = (int)($_POST['hotel_id'] ?? 0);
$hotel    = get_hotel_by_id($hotelId);
if (!$hotel) { flash('error', 'Hotel not found.'); redirect('/search.php'); }

$user     = current_user();
$userId   = $user ? (int)$user['id'] : null;
$author   = $user ? ($user['first_name'] . ' ' . $user['last_name']) : 'Anonymous';
$rating   = max(1, min(5, (int)($_POST['rating'] ?? 5)));
$title    = trim($_POST['title'] ?? '');
$body     = trim($_POST['body'] ?? '');

if (!$body) { flash('error', 'Review body is required.'); redirect('/hotel.php?slug=' . $hotel['slug'] . '#reviews'); }
if (!$title) $title = 'Great stay';

add_review($hotelId, $userId, $author, $rating, $title, $body);
flash('success', 'Thank you for your review!');
redirect('/hotel.php?slug=' . $hotel['slug'] . '#reviews');