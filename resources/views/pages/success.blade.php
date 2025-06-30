<!DOCTYPE html>
<html lang="en">

<head>
    @include('components.head')
</head>

<body class="font-sans antialiased">
    <div class="flex flex-col items-center justify-center pb-10  bg-white min-h-screen">

        <img src="{{ asset('images/success.png') }}" alt="success" class=" mx-auto mb-4" style="width: auto; height: 20rem;">

        <div class="text-4xl  font-semibold mb-10">The process was successful</div>
        <a href="#">
            <button
                class="px-6 py-2 bg-green text-white rounded-lg hover:bg-green-500 transition-all font-medium">
                Back to home
            </button>
        </a>
    </div>
</body>

</html>