
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>

</style>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

        @include('partials.header')

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
       @include('partials.sidebar')

        <!-- MAIN CONTENT -->
        <div class="col-md-10">

@yield('content')

            <!-- FOOTER -->

            @include('partials.footer')
        </div>

    </div>
</div>

</body>
</html>
