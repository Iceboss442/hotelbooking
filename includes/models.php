<?php
/**
 * Model / data-access functions for hotels, rooms, bookings, reviews.
 */
declare(strict_types=1);

// ---------- Hotels ------------------------------------------------
function get_featured_hotels(int $limit = 6): array
{
    $stmt = db()->prepare('SELECT * FROM hotels WHERE featured = 1 ORDER BY id LIMIT :n');
    $stmt->bindValue(':n', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function get_all_destinations(): array
{
    return db()->query('SELECT id, city, country, COUNT(*) AS hotels FROM hotels GROUP BY city, country ORDER BY city')->fetchAll();
}

function get_hotel_by_slug(string $slug): ?array
{
    $stmt = db()->prepare('SELECT * FROM hotels WHERE slug = :s LIMIT 1');
    $stmt->execute([':s' => $slug]);
    return $stmt->fetch() ?: null;
}

function get_hotel_by_id(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM hotels WHERE id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch() ?: null;
}

function count_hotels(array $filters = []): int
{
    [$sql, $params] = build_hotel_query($filters, true);
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

function search_hotels(array $filters, int $limit = 12, int $offset = 0): array
{
    [$sql, $params] = build_hotel_query($filters, false);
    $sql .= ' ORDER BY h.featured DESC, h.star_rating DESC, h.price_from ASC
              LIMIT :limit OFFSET :offset';
    $params[':limit'] = $limit;
    $params[':offset'] = $offset;
    $stmt = db()->prepare($sql);
    foreach ($params as $k => $v) {
        if ($k === ':limit' || $k === ':offset') {
            $stmt->bindValue($k, (int) $v, PDO::PARAM_INT); continue;
        }
        $stmt->bindValue($k, $v);
    }
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Build a parameterised hotel search query (SELECT or COUNT).
 * Supports: target (city/country/keyword), min/max price, star rating,
 * and a list of amenity ids (rooms sharing those amenities).
 */
function build_hotel_query(array $f, bool $count): array
{
    $select = $count
        ? 'SELECT COUNT(DISTINCT h.id)'
        : 'SELECT h.*, (SELECT AVG(rating) FROM reviews WHERE hotel_id = h.id) AS avg_rating,
                  (SELECT COUNT(*) FROM reviews WHERE hotel_id = h.id) AS review_count';
    $sql = $select . ' FROM hotels h';

    $joins = '';
    $where = [];
    $params = [];

    $target = trim((string)($f['target'] ?? ''));
    if ($target !== '') {
        $joins .= ' LEFT JOIN rooms ro ON ro.hotel_id = h.id';
        $kw = '%' . $target . '%';
        $where[] = '(h.name LIKE :t OR h.city LIKE :t OR h.country LIKE :t OR h.short_desc LIKE :t)';
        $params[':t'] = $kw;
    }

    if (!empty($f['min_price'])) {
        $where[] = 'h.price_from >= :minp';
        $params[':minp'] = (float) $f['min_price'];
    }
    if (!empty($f['max_price'])) {
        $where[] = 'h.price_from <= :maxp';
        $params[':maxp'] = (float) $f['max_price'];
    }
    if (!empty($f['stars']) && is_array($f['stars'])) {
        $ints = array_filter(array_map('intval', $f['stars']), fn($v) => $v > 0);
        if ($ints) {
            $placeholders = [];
            foreach (array_values($ints) as $i => $val) {
                $key = ':star' . $i;
                $placeholders[] = $key;
                $params[$key] = $val;
            }
            $where[] = 'h.star_rating IN (' . implode(',', $placeholders) . ')';
        }
    }
    if (!empty($f['amenities']) && is_array($f['amenities'])) {
        $ids = array_filter(array_map('intval', $f['amenities']), fn($v) => $v > 0);
        if ($ids) {
            $joins .= ' JOIN rooms r2 ON r2.hotel_id = h.id
                        JOIN room_amenities ra ON ra.room_id = r2.id';
            $placeholders = [];
            foreach (array_values($ids) as $i => $val) {
                $key = ':am' . $i;
                $placeholders[] = $key;
                $params[$key] = $val;
            }
            $where[] = 'ra.amenity_id IN (' . implode(',', $placeholders) . ')';
            $where[] = 'r2.available = 1';
        }
    }

    if ($joins) {
        $sql .= $joins;
    }
    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    if (!$count) {
        $sql .= ' GROUP BY h.id';
    }
    return [$sql, $params];
}

// ---------- Rooms -------------------------------------------------
function get_rooms_by_hotel(int $hotelId): array
{
    $stmt = db()->prepare('SELECT * FROM rooms WHERE hotel_id = :h ORDER BY price_per_night ASC');
    $stmt->execute([':h' => $hotelId]);
    return $stmt->fetchAll();
}

function get_room_by_id(int $id): ?array
{
    $stmt = db()->prepare('SELECT r.*, h.name AS hotel_name, h.slug AS hotel_slug
                           FROM rooms r JOIN hotels h ON h.id = r.hotel_id
                           WHERE r.id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch() ?: null;
}

function get_room_amenities(int $roomId): array
{
    $stmt = db()->prepare('SELECT a.* FROM room_amenities ra
                           JOIN amenities a ON a.id = ra.amenity_id
                           WHERE ra.room_id = :r ORDER BY a.name');
    $stmt->execute([':r' => $roomId]);
    return $stmt->fetchAll();
}

function get_hotel_amenities_unique(int $hotelId): array
{
    $stmt = db()->prepare('SELECT DISTINCT a.* FROM room_amenities ra
                           JOIN rooms r ON r.id = ra.room_id
                           JOIN amenities a ON a.id = ra.amenity_id
                           WHERE r.hotel_id = :h ORDER BY a.name');
    $stmt->execute([':h' => $hotelId]);
    return $stmt->fetchAll();
}

function get_all_amenities(): array
{
    return db()->query('SELECT * FROM amenities ORDER BY name')->fetchAll();
}

// ---------- Reviews ----------------------------------------------
function get_hotel_reviews(int $hotelId): array
{
    $stmt = db()->prepare('SELECT * FROM reviews WHERE hotel_id = :h ORDER BY created_at DESC');
    $stmt->execute([':h' => $hotelId]);
    return $stmt->fetchAll();
}

function hotel_avg_rating(int $hotelId): float
{
    $stmt = db()->prepare('SELECT AVG(rating) FROM reviews WHERE hotel_id = :h');
    $stmt->execute([':h' => $hotelId]);
    return (float) ($stmt->fetchColumn() ?? 0);
}

function hotel_review_count(int $hotelId): int
{
    $stmt = db()->prepare('SELECT COUNT(*) FROM reviews WHERE hotel_id = :h');
    $stmt->execute([':h' => $hotelId]);
    return (int) $stmt->fetchColumn();
}

function add_review(int $hotelId, ?int $userId, string $authorName, int $rating, string $title, string $body): void
{
    $stmt = db()->prepare('INSERT INTO reviews (hotel_id, user_id, author_name, rating, title, body)
                           VALUES (:h, :u, :a, :r, :t, :b)');
    $stmt->execute([
        ':h' => $hotelId, ':u' => $userId,
        ':a' => $authorName, ':r' => $rating, ':t' => $title, ':b' => $body,
    ]);
}

// ---------- Bookings ---------------------------------------------
function create_booking(array $data): int
{
    $stmt = db()->prepare('INSERT INTO bookings
        (booking_code, user_id, hotel_id, room_id, check_in, check_out, guests, nights,
         price_per_night, total_amount, guest_first_name, guest_last_name, guest_email,
         guest_phone, special_requests, status)
        VALUES
        (:code, :user, :hotel, :room, :ci, :co, :guests, :nights,
         :ppn, :total, :gfn, :gln, :gemail, :gphone, :requests, :status)');
    $stmt->execute([
        ':code' => gen_booking_code(),
        ':user' => $data['user_id'],
        ':hotel' => $data['hotel_id'],
        ':room' => $data['room_id'],
        ':ci' => $data['check_in'],
        ':co' => $data['check_out'],
        ':guests' => $data['guests'],
        ':nights' => $data['nights'],
        ':ppn' => $data['price_per_night'],
        ':total' => $data['total_amount'],
        ':gfn' => $data['guest_first_name'],
        ':gln' => $data['guest_last_name'],
        ':gemail' => $data['guest_email'],
        ':gphone' => $data['guest_phone'] ?? null,
        ':requests' => $data['special_requests'] ?? null,
        ':status' => 'confirmed',
    ]);
    return (int) db()->lastInsertId();
}

function get_booking_by_id(int $id): ?array
{
    $stmt = db()->prepare('SELECT b.*, h.name AS hotel_name, h.slug AS hotel_slug,
                                  h.city, h.country, h.main_image, r.name AS room_name, r.image AS room_image
                           FROM bookings b
                           JOIN hotels h ON h.id = b.hotel_id
                           JOIN rooms r ON r.id = b.room_id
                           WHERE b.id = :id');
    $stmt->execute([':id' => $id]);
    return $stmt->fetch() ?: null;
}

function get_bookings_by_code(string $code): ?array
{
    $stmt = db()->prepare('SELECT b.*, h.name AS hotel_name, h.slug AS hotel_slug,
                                  h.city, h.country, h.main_image, r.name AS room_name
                           FROM bookings b
                           JOIN hotels h ON h.id = b.hotel_id
                           JOIN rooms r ON r.id = b.room_id
                           WHERE b.booking_code = :c LIMIT 1');
    $stmt->execute([':c' => $code]);
    return $stmt->fetch() ?: null;
}

function get_user_bookings(int $userId): array
{
    $stmt = db()->prepare('SELECT b.*, h.name AS hotel_name, h.slug AS hotel_slug,
                                  h.city, h.country, h.main_image, r.name AS room_name
                           FROM bookings b
                           JOIN hotels h ON h.id = b.hotel_id
                           JOIN rooms r ON r.id = b.room_id
                           WHERE b.user_id = :u
                           ORDER BY b.check_in DESC');
    $stmt->execute([':u' => $userId]);
    return $stmt->fetchAll();
}

function get_all_bookings_admin(): array
{
    return db()->query("SELECT b.*, h.name AS hotel_name, h.city,
                              CONCAT(u.first_name,' ',u.last_name) AS guest_name, u.email
                       FROM bookings b
                       JOIN hotels h ON h.id = b.hotel_id
                       JOIN users u ON u.id = b.user_id
                       ORDER BY b.created_at DESC")->fetchAll();
}

function update_booking_status(int $id, string $status): void
{
    $stmt = db()->prepare('UPDATE bookings SET status = :s WHERE id = :id');
    $stmt->execute([':s' => $status, ':id' => $id]);
}

// ---------- Admin hotel/room management --------------------------
function admin_get_hotels(): array
{
    return db()->query('SELECT h.*, (SELECT COUNT(*) FROM rooms WHERE hotel_id = h.id) AS room_count
                        FROM hotels h ORDER BY h.id DESC')->fetchAll();
}

function admin_create_hotel(array $d): void
{
    $stmt = db()->prepare('INSERT INTO hotels (name, slug, city, country, address, latitude, longitude,
        star_rating, short_desc, description, price_from, featured, main_image, gallery)
        VALUES (:name,:slug,:city,:country,:address,:lat,:lng,:stars,:sd,:desc,:pf,:feat,:img,:gal)');
    $stmt->execute([
        ':name' => $d['name'], ':slug' => $d['slug'], ':city' => $d['city'],
        ':country' => $d['country'], ':address' => $d['address'] ?? null,
        ':lat' => $d['latitude'] ?? null, ':lng' => $d['longitude'] ?? null,
        ':stars' => (int)$d['star_rating'], ':sd' => $d['short_desc'],
        ':desc' => $d['description'], ':pf' => (float)$d['price_from'],
        ':feat' => (int)!empty($d['featured']), ':img' => $d['main_image'] ?? null,
        ':gal' => $d['gallery'] ?? null,
    ]);
}

function admin_update_hotel(int $id, array $d): void
{
    $stmt = db()->prepare('UPDATE hotels SET name=:name, slug=:slug, city=:city, country=:country,
        address=:address, latitude=:lat, longitude=:lng, star_rating=:stars,
        short_desc=:sd, description=:desc, price_from=:pf, featured=:feat,
        main_image=:img, gallery=:gal WHERE id=:id');
    $stmt->execute([
        ':name' => $d['name'], ':slug' => $d['slug'], ':city' => $d['city'],
        ':country' => $d['country'], ':address' => $d['address'] ?? null,
        ':lat' => $d['latitude'] ?? null, ':lng' => $d['longitude'] ?? null,
        ':stars' => (int)$d['star_rating'], ':sd' => $d['short_desc'],
        ':desc' => $d['description'], ':pf' => (float)$d['price_from'],
        ':feat' => (int)!empty($d['featured']), ':img' => $d['main_image'] ?? null,
        ':gal' => $d['gallery'] ?? null, ':id' => $id,
    ]);
}

function admin_delete_hotel(int $id): void
{
    db()->prepare('DELETE FROM hotels WHERE id = :id')->execute([':id' => $id]);
}

function admin_get_rooms(): array
{
    return db()->query('SELECT r.*, h.name AS hotel_name
                        FROM rooms r JOIN hotels h ON h.id = r.hotel_id
                        ORDER BY r.id DESC')->fetchAll();
}

function admin_get_rooms_by_hotel(int $hotelId): array
{
    $stmt = db()->prepare('SELECT * FROM rooms WHERE hotel_id = :h ORDER BY id');
    $stmt->execute([':h' => $hotelId]);
    return $stmt->fetchAll();
}

function admin_create_room(array $d): void
{
    $stmt = db()->prepare('INSERT INTO rooms (hotel_id, name, description, price_per_night,
        capacity, bed_type, size_sqm, image, available)
        VALUES (:h,:name,:desc,:ppn,:cap,:bed,:size,:img,:av)');
    $stmt->execute([
        ':h' => (int)$d['hotel_id'], ':name' => $d['name'], ':desc' => $d['description'],
        ':ppn' => (float)$d['price_per_night'], ':cap' => (int)($d['capacity'] ?? 2),
        ':bed' => $d['bed_type'] ?? null, ':size' => $d['size_sqm'] ?? null,
        ':img' => $d['image'] ?? null, ':av' => (int)!empty($d['available']),
    ]);
}

function admin_update_room(int $id, array $d): void
{
    $stmt = db()->prepare('UPDATE rooms SET hotel_id=:h, name=:name, description=:desc,
        price_per_night=:ppn, capacity=:cap, bed_type=:bed, size_sqm=:size,
        image=:img, available=:av WHERE id=:id');
    $stmt->execute([
        ':h' => (int)$d['hotel_id'], ':name' => $d['name'], ':desc' => $d['description'],
        ':ppn' => (float)$d['price_per_night'], ':cap' => (int)($d['capacity'] ?? 2),
        ':bed' => $d['bed_type'] ?? null, ':size' => $d['size_sqm'] ?? null,
        ':img' => $d['image'] ?? null, ':av' => (int)!empty($d['available']), ':id' => $id,
    ]);
}

function admin_delete_room(int $id): void
{
    db()->prepare('DELETE FROM rooms WHERE id = :id')->execute([':id' => $id]);
}

function nights_between(string $in, string $out): int
{
    $start = strtotime($in);
    $end   = strtotime($out);
    if ($end <= $start) return 0;
    return (int) round(($end - $start) / 86400);
}
