let projects = [];
let editId = null;

// 🔹 OUVRIR MODAL AJOUT
function openAddModal() {
  document.getElementById("addModal").style.display = "flex";
}

function closeAddModal() {
  document.getElementById("addModal").style.display = "none";
}

// 🔹 OUVRIR MODAL EDIT
function openEditModal() {
  document.getElementById("editModal").style.display = "flex";
}

function closeEditModal() {
  document.getElementById("editModal").style.display = "none";
}

// 🔹 AJOUT PROJET
function saveProject() {

  let project = {
    id: Date.now(),
    title: document.getElementById("title").value,
    description: document.getElementById("description").value,
    image: document.getElementById("image").value,
    liveDemo: document.getElementById("liveDemo").value,
    sourceCode: document.getElementById("sourceCode").value
  };

  projects.push(project);

  renderProjects();
  closeAddModal();
}

// 🔹 AFFICHAGE
function renderProjects() {
  let container = document.getElementById("projectsList");
  container.innerHTML = "";

  projects.forEach(p => {
    container.innerHTML += `
      <div class="card">
        <h3>${p.title}</h3>
        <p>${p.description}</p>

        <button onclick="editProject(${p.id})">Modifier</button>
        <button onclick="deleteProject(${p.id})">Supprimer</button>
      </div>
    `;
  });
}

// 🔹 EDIT
function editProject(id) {
  let project = projects.find(p => p.id === id);

  editId = id;

  document.getElementById("editTitle").value = project.title;
  document.getElementById("editDescription").value = project.description;

  openEditModal();
}

// 🔹 UPDATE
function updateProject() {
  let project = projects.find(p => p.id === editId);

  project.title = document.getElementById("editTitle").value;
  project.description = document.getElementById("editDescription").value;

  renderProjects();
  closeEditModal();
}

// 🔹 DELETE
function deleteProject(id) {
  projects = projects.filter(p => p.id !== id);
  renderProjects();
}

// init
renderProjects();