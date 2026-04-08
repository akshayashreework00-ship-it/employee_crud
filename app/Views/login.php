<!DOCTYPE html>
<html>
    <head>
        <title>Login</title>
        <link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>">
        <style>
            body{
            background:#f4f7fb;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:Segoe UI;
            }

            .login-box{
            width:350px;
            background:white;
            padding:30px;
            border-radius:10px;
            box-shadow:0 5px 20px rgba(0,0,0,0.1);
            }
        </style>
    </head>

    <body>
        <div class="login-box">
            <h3 class="text-center mb-4">Login</h3>
            <form action="<?= base_url('login/check') ?>" method="post">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                Login
                </button>
            </form>

            <?php if(session()->getFlashdata('error')){ ?>
                <div class="alert alert-danger mt-3">
                <?= session()->getFlashdata('error') ?>
                </div>
            <?php } ?>

        </div>

    </body>
</html>