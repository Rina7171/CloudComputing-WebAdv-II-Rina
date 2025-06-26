<!DOCTYPE html>
<html lang="en">

<head>
    @include('components.head')
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen w-full flex flex-col bg-white">
        <!-- navigation -->
        <x-navbar></x-navbar>
        {{$slot}}

        <!-- footer -->
        <x-footer></x-footer>
    </div>
</body>

</html>