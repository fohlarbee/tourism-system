<?php
$plainPassword = "admin123";

// Generate hash
$hash = password_hash($plainPassword, PASSWORD_BCRYPT);

echo "Plain password: " . $plainPassword . "<br>";
echo "Generated hash: " . $hash . "<br>";

// Test verification
if (password_verify($plainPassword, $hash)) {
    echo "✅ Password works!";
} else {
    echo "❌ Password does NOT work!";
}
