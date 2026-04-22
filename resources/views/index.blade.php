<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrador de tareas</title>

    <style>
        body {
            font-family: Arial;
            margin: 40px;
            background: #f4f4f4;
        }

        h1 {
            color: #333;
        }

        input, select, button {
            padding: 8px;
            margin: 5px;
        }

        button {
            cursor: pointer;
        }

        .task {
            background: white;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
        }

        .pending { border-left: 5px solid orange; }
        .in_progress { border-left: 5px solid blue; }
        .done { border-left: 5px solid green; }
    </style>
</head>

<body>

<h1>Administrador de tareas</h1>

<!-- Crear tarea -->
<input type="text" id="title" placeholder="Título">
<input type="text" id="description" placeholder="Descripción">

<select id="status">
    <option value="pending">Pendiente</option>
    <option value="in_progress">En progreso</option>
    <option value="done">Finalizada</option>
</select>

<button onclick="createTask()">Crear tarea</button>

<br><br>

<!-- Filtro -->
<select onchange="filterTasks(this.value)">
    <option value="">Todas</option>
    <option value="pending">Pendiente</option>
    <option value="in_progress">En progreso</option>
    <option value="done">Finalizada</option>
</select>

<hr>

<!-- Lista -->
<div id="taskList"></div>

<script>
const API = "/api/tasks";

// Obtener tareas
const getTasks = async (status = "") => {
    let url = API;
    if (status) url += `?status=${status}`;

    const res = await fetch(url);
    const json = await res.json();

    const list = document.getElementById("taskList");
    list.innerHTML = "";

    json.data.forEach(task => {
        list.innerHTML += `
            <div class="task ${task.status}">
                <b>${task.title}</b><br>
                ${task.description ?? ''}<br>
                Estado: ${task.status}

                <br><br>

                <button onclick="updateStatus(${task.id}, 'pending')">Pendiente</button>
                <button onclick="updateStatus(${task.id}, 'in_progress')">En progreso</button>
                <button onclick="updateStatus(${task.id}, 'done')">Finalizada</button>

                <button onclick="deleteTask(${task.id})">Eliminar</button>
            </div>
        `;
    });
};

// Crear tarea
const createTask = async () => {
    const title = document.getElementById("title").value;
    const description = document.getElementById("description").value;
    const status = document.getElementById("status").value;

    await fetch(API, {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ title, description, status })
    });

    getTasks();
};

// Eliminar
const deleteTask = async (id) => {
    await fetch(`${API}/${id}`, { method: "DELETE" });
    getTasks();
};

// Actualizar estado
const updateStatus = async (id, status) => {
    await fetch(`${API}/${id}`, {
        method: "PUT",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ status })
    });

    getTasks();
};

// Filtrar
const filterTasks = (status) => {
    getTasks(status);
};

// Inicial
getTasks();
</script>

</body>
</html>