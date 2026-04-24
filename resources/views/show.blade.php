<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>{{ $project->title }}</title>
</head>
<body>

<h1>{{ $project->title }}</h1>

<p>{{ $project->subtitle }}</p>

<img src="/uploads/{{ $project->image_card }}" width="400">

<p>{{ $project->description }}</p>

<h3>Technologies :</h3>
<p>{{ $project->tools }}</p>

<a href="{{ $project->live_demo }}" target="_blank">
Voir le projet
</a>

</body>
</html>