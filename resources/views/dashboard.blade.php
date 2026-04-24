<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<style>
body{
    margin:0;
    font-family:Arial;
    display:flex;
}

/* SIDEBAR */
.sidebar{
    width:220px;
    height:100vh;
    background:#132A41;
    color:white;
    padding:20px;
}

.sidebar button{
    width:100%;
    padding:10px;
    margin-top:10px;
    cursor:pointer;
}

/* CONTENT */
.content{
    flex:1;
    padding:20px;
    background:#f5f5f5;
}

/* TABLE */
table{
    background:white;
    border-collapse:collapse;
}

th{
    background:#132A41;
    color:white;
}

td,th{
    padding:10px;
}

/* MODAL */
.overlay{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,.6);
    z-index:99;
}

.modal{
    display:none;
    position:fixed;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
    width:500px;
    max-width:95%;
    background:white;
    padding:20px;
    border-radius:12px;
    z-index:100;
    max-height:90vh;
    overflow:auto;
}

.modal.active,
.overlay.active{
    display:block;
}

.modal form{
    display:flex;
    flex-direction:column;
    gap:12px;
}

.modal input,
.modal textarea,
.modal select{
    padding:10px;
    border:1px solid #ccc;
    border-radius:8px;
}

.modal-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Admin</h2>
    <button id="openAddModal">+ Ajouter projet</button>
</div>

<!-- CONTENT -->
<div class="content">

    <h1>Projets</h1>

    <table border="1" width="100%">
        <thead>
            <tr>
              <th>ID</th>
              <th>Image</th>
              <th>Titre</th>
              <th>Status</th>
              <th>Tools</th>
              <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        @foreach($projects as $project)
            <tr>
                <td>{{ $project->id }}</td>
                <td>
                  @if($project->image_card)
                  <img src="/uploads/{{ $project->image_card }}" width="70" style="border-radius:8px;">
                  @else
                  Aucune image
                  @endif
                </td>
                <td>{{ $project->title }}</td>

                <td>
                    @if($project->status == 'valide')
                        ✅ Validé
                    @else
                        ⏳ En cours
                    @endif
                </td>

                <td>{{ $project->tools }}</td>

                <td>

                    <!-- EDIT -->
                    <button type="button"
                        class="openEditBtn"
                        data-id="{{ $project->id }}"
                        data-title="{{ $project->title }}"
                        data-subtitle="{{ $project->subtitle }}"
                        data-description="{{ $project->description }}"
                        data-status="{{ $project->status }}"
                        data-tools="{{ $project->tools }}"
                        data-live_demo="{{ $project->live_demo }}"
                        data-slug="{{ $project->slug }}">
                        Edit
                    </button>

                    <!-- DELETE -->
                    <form action="/admin/projects/{{ $project->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                        onclick="return confirm('Supprimer ce projet ?')">
                            Delete
                        </button>
                    </form>

                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>

<!-- OVERLAY -->
<div class="overlay" id="overlay"></div>

<!-- ADD MODAL -->
<div class="modal" id="addModal">

    <div class="modal-header">
        <h2>Ajouter Projet</h2>
        <button type="button" id="closeAddModal">X</button>
    </div>

    <form action="/admin/projects/store" method="POST" enctype="multipart/form-data">
        @csrf

        <input type="text" name="title" placeholder="Nom projet" required>
        <input type="text" name="subtitle" placeholder="Sous-titre">
        <textarea name="description" placeholder="Description"></textarea>

        <select name="status">
            <option value="encours">En cours</option>
            <option value="valide">Validé</option>
        </select>

        <label>Image Carte</label>
        <input type="file" name="image_card">

        <label>Carousel 1</label>
        <input type="file" name="carousel_1">

        <label>Carousel 2</label>
        <input type="file" name="carousel_2">

        <label>Carousel 3</label>
        <input type="file" name="carousel_3">

        <input type="text" name="tools" placeholder="HTML, CSS, JS">
        <input type="text" name="live_demo" placeholder="Lien démo">

        <button type="submit">Enregistrer</button>
    </form>

</div>

<!-- EDIT MODAL -->
<div class="modal" id="editModal">

    <div class="modal-header">
        <h2>Modifier Projet</h2>
        <button type="button" id="closeEditModal">X</button>
    </div>

    <form id="editForm" method="POST">
        @csrf

        <input type="text" id="edit_title" name="title">
        <input type="text" id="edit_subtitle" name="subtitle">
        <textarea id="edit_description" name="description"></textarea>

        <select id="edit_status" name="status">
            <option value="encours">En cours</option>
            <option value="valide">Validé</option>
        </select>

        <input type="text" id="edit_tools" name="tools">
        <input type="text" id="edit_live_demo" name="live_demo">
        <input type="text" id="edit_slug" name="slug">

        <button type="submit">Modifier</button>
    </form>

</div>

<script>
const openBtn = document.getElementById("openAddModal");
const closeBtn = document.getElementById("closeAddModal");
const modal = document.getElementById("addModal");

const editModal = document.getElementById("editModal");
const closeEditBtn = document.getElementById("closeEditModal");

const overlay = document.getElementById("overlay");
const editButtons = document.querySelectorAll(".openEditBtn");

/* OPEN ADD */
openBtn.addEventListener("click", () => {
    modal.classList.add("active");
    overlay.classList.add("active");
});

/* CLOSE ADD */
closeBtn.addEventListener("click", () => {
    modal.classList.remove("active");
    overlay.classList.remove("active");
});

/* OPEN EDIT */
editButtons.forEach(btn => {
    btn.addEventListener("click", () => {

        document.getElementById("edit_title").value = btn.dataset.title;
        document.getElementById("edit_subtitle").value = btn.dataset.subtitle;
        document.getElementById("edit_description").value = btn.dataset.description;
        document.getElementById("edit_status").value = btn.dataset.status;
        document.getElementById("edit_tools").value = btn.dataset.tools;
        document.getElementById("edit_live_demo").value = btn.dataset.live_demo;
        document.getElementById("edit_slug").value = btn.dataset.slug;

        document.getElementById("editForm").action =
            "/admin/projects/" + btn.dataset.id + "/update";

        editModal.classList.add("active");
        overlay.classList.add("active");
    });
});

/* CLOSE EDIT */
closeEditBtn.addEventListener("click", () => {
    editModal.classList.remove("active");
    overlay.classList.remove("active");
});

/* CLOSE ALL */
overlay.addEventListener("click", () => {
    modal.classList.remove("active");
    editModal.classList.remove("active");
    overlay.classList.remove("active");
});
</script>

</body>
</html>