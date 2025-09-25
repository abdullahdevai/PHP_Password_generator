<?php
function generatePassword($length = 12, $includeUpper = true, $includeNumbers = true, $includeSymbols = true)
{
    $lowercase = 'abcdefghijklmnopqrstuvwxyz';
    $uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $numbers = '0123456789';
    $symbols = '!@#$%^&*()-_=+[]{}<>?';

    $characters = $lowercase;
    if ($includeUpper) $characters .= $uppercase;
    if ($includeNumbers) $characters .= $numbers;
    if ($includeSymbols) $characters .= $symbols;

    $password = '';
    $maxIndex = strlen($characters) - 1;

    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[random_int(0, $maxIndex)];
    }

    return $password;
}

// Handle form submission
$password = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $length = isset($_POST['length']) ? (int)$_POST['length'] : 12;
    $upper = isset($_POST['uppercase']);
    $numbers = isset($_POST['numbers']);
    $symbols = isset($_POST['symbols']);

    $password = generatePassword($length, $upper, $numbers, $symbols);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Password Generator</title>
    <link rel="stylesheet" href="bootstrap/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h5 class="mb-0 text-center">Password Generator by AB</h5>
                    </div>
                    <div class="card-body">
                        <form method="post">
                            <div class="mb-3">
                                <label for="length" class="form-label">Enter password Length</label>
                                <input type="number" class="form-control" id="length" name="length" value="12" min="4" max="64" required>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="uppercase" id="uppercase" checked>
                                <label class="form-check-label" for="uppercase">Include Uppercase Letters</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="numbers" id="numbers" checked>
                                <label class="form-check-label" for="numbers">Include Numbers</label>
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="symbols" id="symbols" checked>
                                <label class="form-check-label" for="symbols">Include Symbols</label>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Generate Password</button>
                        </form>
                        <?php if (!empty($password)): ?>
                            <div class="mt-4">
                                <label class="form-label">Generated Password</label>
                                <input type="text" class="form-control" readonly value="<?= htmlspecialchars($password) ?>">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>