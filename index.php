<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Lista de Exercícios</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f2f4f7;
            padding: 40px;
            display: flex;
            justify-content: center;
        }

        .card {
            background: #fff;
            width: 450px;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        h2 {
            margin-top: 0;
            text-align: center;
        }

        .input-area {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        input {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            width: 100%;
        }

        button {
            background: #4caf50;
            color: #fff;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 15px;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #43a047;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            background: #f9f9f9;
            margin-bottom: 10px;
            padding: 10px 14px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid #ddd;
        }

        .btn-del {
            background: #e63946;
            padding: 6px 10px;
            border-radius: 6px;
            color: #fff;
            cursor: pointer;
            transition: 0.2s;
            border: none;
        }

        .btn-del:hover {
            background: #d62839;
        }
    </style>
</head>

<body>

    <div class="card">
        <h2>Lista de Exercícios</h2>

        <div class="input-area">
            <input id="input-nome" type="text" placeholder="Ex.: Supino">
            <input id="input-reps" type="number" placeholder="Repetições">
            <input id="input-carga" type="number" placeholder="Carga (kg)">
            <button id="btn-add">+</button>
        </div>

        <ul id="lista"></ul>
    </div>

    <script>
        const nome = document.getElementById('input-nome');
        const reps = document.getElementById('input-reps');
        const carga = document.getElementById('input-carga');
        const btn = document.getElementById('btn-add');
        const lista = document.getElementById('lista');

        btn.addEventListener('click', addExercicio);

        function addExercicio() {
            const n = nome.value.trim();
            const r = reps.value.trim();
            const c = carga.value.trim();

            if (!n || !r || !c) return;

            const li = document.createElement('li');
            li.innerHTML = `
                <span><strong>${n}</strong> — ${r} reps — ${c}kg</span>
                <button class="btn-del">Excluir</button>
            `;

            li.querySelector('.btn-del').addEventListener('click', () => li.remove());

            lista.appendChild(li);

            nome.value = "";
            reps.value = "";
            carga.value = "";
        }
    </script>

</body>

</html>