<!DOCTYPE html>
<html lang="en">

<head>
    @include('components.head')
</head>

<body class="font-sans antialiased">


    <div class="min-h-screen w-full flex flex-col bg-gray-100">
        {{$slot}}
    </div>

    <x-footer></x-footer>
</body>



</html>