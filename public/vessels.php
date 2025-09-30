<?php
// public/vessels.php
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/sidebar.php';
?>

<div class="main">
	<div class="header-row">
		<h1>Gerenciar Embarcações</h1>
		<a href="vessel_create.php" class="btn">+ Nova Embarcação</a>
	</div>

	<table class="table" id="vessels-table">
		<thead>
			<tr>
				<th>ID</th>
				<th>Nome</th>
				<th>Status</th>
				<th>Tipo</th>
				<th>Doca</th>
				<th>Dimensões (m)</th>
				<th>Ações</th>
			</tr>
		</thead>
		<tbody>
		</tbody>
	</table>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<style>
	/* Botão Atracar */
	.btn-atracar {
		background-color: #34d399;
		color: #fff;
		border: none;
		padding: 6px 12px;
		border-radius: 6px;
		cursor: pointer;
		font-weight: bold;
		font-size: 0.9rem;
		transition: all 0.2s ease-in-out;
	}

	.btn-atracar:hover {
		background-color: #10b981;
		transform: translateY(-1px);
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
	}

	/* Botão Desatracar */
	.btn-desatracar {
		background-color: #f87171;
		color: #fff;
		border: none;
		padding: 6px 12px;
		border-radius: 6px;
		cursor: pointer;
		font-weight: bold;
		font-size: 0.9rem;
		transition: all 0.2s ease-in-out;
	}

	.btn-desatracar:hover {
		background-color: #ef4444;
		transform: translateY(-1px);
		box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
	}
</style>

<script>
	async function loadVessels() {
		try {
			const res = await fetch("http://localhost:8080/embarcacoes");
			const vessels = await res.json();

			const tbody = document.querySelector("#vessels-table tbody");
			tbody.innerHTML = "";

			vessels.forEach(v => {
				const btnClass = v.status === "ATRACADA" ? "btn-desatracar" : "btn-atracar";
				const btnText = v.status === "ATRACADA" ? "Desatracar" : "Atracar";

				const tr = document.createElement("tr");
				tr.innerHTML = `
	<td>${v.id}</td>
	<td>${v.nome}</td>
	<td>${v.status}</td>
	<td>${v.tipo}</td>
	<td>${v.doca ?? '-'}</td>
	<td>${v.comprimento} x ${v.largura}</td>
	<td>
		<button 
			class="${btnClass}" 
			data-id="${v.id}" 					
		>
			${btnText}
		</button>
	</td>
`;

				tbody.appendChild(tr);
			});

			attachDockingEvents();
		} catch (err) {
			alert("Erro ao carregar embarcações: " + err);
		}
	}

	function attachDockingEvents() {
		document.querySelectorAll(".btn-atracar, .btn-desatracar").forEach(btn => {
			btn.addEventListener("click", async () => {
				const payload = {
					id: btn.dataset.id,
				};

				const url = btn.classList.contains("btn-atracar")
					? "http://localhost:8080/atracar"
					: "http://localhost:8080/desatracar";

				try {
					const res = await fetch(url, {
						method: "POST",
						headers: { "Content-Type": "application/json" },
						body: JSON.stringify(payload)
					});
					const text = await res.text();
					alert("Resposta: " + text);

					// Atualiza a lista após ação
					loadVessels();
				} catch (err) {
					alert("Erro ao processar ação: " + err);
				}
			});
		});
	}

	// Carrega ao abrir a página
	loadVessels();
</script>