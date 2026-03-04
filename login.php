<?php include "handy_methods.php" ?>
<!DOCTYPE html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dennis is Dating</title>
    <link rel="stylesheet" href="../style.css">
    <script src="./script.js" defer></script>
</head>

<body>

    <div id="container">
        <?php include "header.php" ?>
        <section>

            <article>
                <h2>Please log in or sign up below</h2>
                <?php include "./view_login.php" ?>
                <!-- to do: include "./view_register.php" -->
            </article>

        </section>

        <!-- The footer contains social media links and contact details -->
        <footer>
            Made by Omar & Sergei<sup>&#169;</sup>
        </footer>

    </div>
</body>

</html>