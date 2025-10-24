<!DOCTYPE html>
<html lang="en">
<head class="bg-blue-500/50 text-white">
    <meta charset="UTF-8">
     <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My First HTML Page</title>
    <style>



    </style>
</head>
<body class="font-serif font-large p-5 text-xl bg-green-500/5" >

    <header class="text-center border-x-3 border-blue-500/50 border-y-3 border-blue-500/50 outline-3 outline-offset-3 bg-blue-400/50 bg-blue-500/50 text-white mx-100 table-fixed md:table-fixed caption-top border-separate border border-gray-400 border-spacing-2 shadow-5xs rounded-sm outline-2 outline-offset-2">
        <h1>My Bio Data</h1>
    </header>

    <main class="mt-5 mx-100">
        <h3></h3>
      <h3><ul>Name: {{$Fname }}</ul></h3>
       <h3><ul>Age: {{$age }}</ul></h3>
       <h3><ul>Address: {{$address }}</ul></h3>
       <h3><ul>Occupation: {{$Occupation }} </ul></h3>
       <h3><ul>Email: {{$email }}</ul></h3><br>

       <h3><ul>Hobbies: {{$hobbies1 }}, {{$hobbies2 }}, {{$hobbies3 }}</ul></h3><br>

    <h3><ul>Skills</ul></h3>
       <h3><ul><li> {{$skills1 }}</li></ul></h3>
        <h3><ul><li>{{$skills2 }}</li></ul></h3>
        <h3><ul><li>{{$skills3 }}</li></ul></h3><br>

        <title>Education</title>

     <table class="mx-15 table-fixed md:table-fixed caption-top border-separate border border-gray-400 border-spacing-2 shadow-5xs rounded-sm outline-2 outline-offset-2">
       <th colspan=3 class="text-white border-x-3 border-blue-500/50 border-y-3 border-blue-500/50 outline-2 outline-offset-2 bg-blue-400/50">Education</th>
        <tr>
            <th class="text-white border-x-3 border-blue-500/50 border-y-3 border-blue-500/50 outline-2 outline-offset-2 bg-blue-400/50">Level</th>
            <th class="text-white border-x-3 border-blue-500/50 border-y-3 border-blue-500/50 outline-2 outline-offset-2 bg-blue-400/50">School</th>
            <th class="text-white border-x-3 border-blue-500/50 border-y-3 border-blue-500/50 outline-2 outline-offset-2 bg-blue-400/50">Year Graduated</th>
        </tr>
        <tr>
            <td class= "border-x-3 border-blue-500/50 border-y-3 border-gray-500/50 outline-2 outline-offset-2 ">College</td>
            <td class= "border-x-3 border-blue-500/50 border-y-3 border-gray-500/50 outline-2 outline-offset-2">Saint Louis College</td>
            <td class= "border-x-3 border-blue-500/50 border-y-3 border-gray-500/50 outline-2 outline-offset-2">2022</td>
        </tr>
        <tr>
            <td class= "border-x-3 border-blue-500/50 border-y-3 border-gray-500/50 outline-2 outline-offset-2">High School</td>
            <td class= "border-x-3 border-blue-500/50 border-y-3 border-gray-500/50 outline-2 outline-offset-2">Queen of Peace High School</td>
            <td class= "border-x-3 border-blue-500/50 border-y-3 border-gray-500/50 outline-2 outline-offset-2">2018</td>
        </tr>
    </table>
    </main>
    </main>

