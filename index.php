<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>IntelliTasks</title>
    <link rel="stylesheet" href="./css/intellitasks.css">
    <style>
        /* Header con menú */
        .main-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }
        .logo {
            font-weight: 700;
            font-size: 20px;
            color: var(--primary);
        }
        .nav-menu {
            display: flex;
            gap: 15px;
        }
        .nav-menu button {
            background: transparent;
            border: none;
            padding: 8px 12px;
            border-radius: var(--radius);
            cursor: pointer;
            font-weight: 500;
            transition: 0.2s;
        }
        .nav-menu button:hover, .nav-menu button.active {
            background: var(--primary);
            color: #fff;
        }
    </style>
</head>
<body>

    <!-- Header con menú -->
    <header class="main-header">
        <div class="logo">IntelliTasks</div>
        <nav class="nav-menu">
            <button class="active">Tareas</button>
            <button>Estadísticas</button>
            <button>Configuración</button>
        </nav>
    </header>

    <div class="container">
        <div class="panel">
            <!-- Formulario para añadir tareas -->
            <form class="quick-add">
                <input type="text" placeholder="Agregar nueva tarea...">
                <button type="submit">Añadir</button>
            </form>

            <!-- Lista de tareas -->
            <div class="list">
                <div class="task fade-in">
                    <div class="left">
                        <div class="checkbox"></div>
                    </div>
                    <div class="content">
                        <div class="title">Ejemplo de tarea</div>
                        <div class="meta">
                            <span class="tag high">Alta</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <aside class="sidebar">
            <div class="stat-card">
                <p><strong>3</strong> tareas pendientes</p>
            </div>
            <div class="filters">
                <button class="filter-btn active">Todas</button>
                <button class="filter-btn">Completadas</button>
                <button class="filter-btn">Pendientes</button>
            </div>
        </aside>
    </div>

</body>
</html>
