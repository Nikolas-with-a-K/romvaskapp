<!DOCTYPE html>
<html lang="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sengevask - Velg bruker</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body>
    <main class="container">
        <h1>Velg bruker</h1>
        <p class="intro">Velg hvilken rolle du bruker i sengevaskappen.</p>

        <div class="role-buttons">
            <button type="button" id="washer-acount">Ansatte i sengevaskeriet</button>
            <button type="button" id="leader-acount">Leder</button>
        </div>

        <section id="name-form" class="panel" hidden>
            <h2>Registrer navn</h2>
            <form id="user-form">
                <label for="first-name">Fornavn</label>
                <input type="text" id="first-name" name="first_name" maxlength="50" autocomplete="given-name" required>

                <label for="last-name">Etternavn</label>
                <input type="text" id="last-name" name="last_name" maxlength="50" autocomplete="family-name" required>

                <button type="submit" id="save-name">Lagre navn</button>
            </form>
            <p id="message" role="status" aria-live="polite"></p>
            <button type="button" id="continue-washer" disabled>Fortsett til sengevaskeriet</button>
        </section>
    </main>
    <script type="module" src="script.js?v=11"></script>
</body>
</html>
