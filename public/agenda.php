<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <title>Agenda</title>
  <link rel="stylesheet" href=".\styles\main.css">
</head>

<body>
  <div class="container">
    <aside class="sidebar">
      <img src="https://via.placeholder.com/80" alt="Perfil">
      <nav>
        <button onclick="location.href='agenda.html'"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
            <path fill="currentColor" d="M15 2h2v2h4v18H3V4h4V2h2v2h6zM9 6H5v2h14V6zm-4 4v10h14V10zm2 2h2v2H7zm6 0h-2v2h2zm2 0h2v2h-2zm-6 4H7v2h2zm2 0h2v2h-2zm6 0h-2v2h2z" />
          </svg>Agenda</button>
        <button> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
            <path fill="currentColor" d="M17 2h-2v2H9V2H7v2H3v18h4v-2H5V10h14v10h-2v2h4V4h-4zM7 6h12v2H5V6zm6 16h-2v-6H9v-2h2v-2h2v2h2v2h-2zm2-6v2h2v-2zm-6 0v2H7v-2z" />
          </svg> Registrar</button>
        <button> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
            <path fill="currentColor" d="M10 3H8v2H6v2h2V5h2v2h2v2h-2v2H8v2H6v2H4v-2H2v2h2v2h2v-2h4v2h2v2h-2v2h2v-2h2v-2h-2v-4h2v-2h2v2h2v2h2v-2h2v-2h-2v2h-2v-2h-2V9h2V5h-4v2h-2V5h-2z" />
          </svg>Pacientes</button>

        <button> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
            <path fill="currentColor" d="M13 2h-2v6h2zm0 14h-2v6h2zm9-5v2h-6v-2zM8 13v-2H2v2zm7-6h2v2h-2zm4-2h-2v2h2zM9 7H7v2h2zM5 5h2v2H5zm10 12h2v2h2v-2h-2v-2h-2zm-8 0v-2h2v2zv2H5v-2z" />
          </svg> Config </button>
      </nav>
    </aside>

    <main class="content">
      <h2>Agenda de Pacientes</h2>
      <div class="search-bar">
        <input type="text" placeholder="Pesquisar por nome...">
        <select>
          <option>Filtrar por idade</option>
          <option>Até 20 anos</option>
          <option>21 - 40 anos</option>
          <option>41 - 60 anos</option>
          <option>+60 anos</option>
        </select>
      </div>

      <table class="table">
        <thead>
          <tr>
            <th>Nome</th>
            <th>Idade</th>
            <th>Telefone</th>
            <th>Observação</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Ana Souza</td>
            <td>29</td>
            <td>(11) 98877-1234</td>
            <td>Retorno marcado</td>
          </tr>
          <tr>
            <td>Bruno Lima</td>
            <td>42</td>
            <td>(21) 98765-4321</td>
            <td>Primeira consulta</td>
          </tr>
          <tr>
            <td>Carla Mendes</td>
            <td>35</td>
            <td>(31) 99876-1111</td>
            <td>Exames pendentes</td>
          </tr>
          <tr>
            <td>Diego Rocha</td>
            <td>50</td>
            <td>(41) 97777-2222</td>
            <td>Consulta anual</td>
          </tr>
          <tr>
            <td>Eduarda Pinto</td>
            <td>19</td>
            <td>(81) 96666-3333</td>
            <td>Vacinação</td>
          </tr>
          <tr>
            <td>Felipe Santos</td>
            <td>27</td>
            <td>(61) 95555-4444</td>
            <td>Especialista</td>
          </tr>
          <tr>
            <td>Gabriela Alves</td>
            <td>33</td>
            <td>(85) 94444-5555</td>
            <td>Pré-natal</td>
          </tr>
          <tr>
            <td>Henrique Costa</td>
            <td>60</td>
            <td>(51) 93333-6666</td>
            <td>Retorno exames</td>
          </tr>
          <tr>
            <td>Isabela Nunes</td>
            <td>25</td>
            <td>(71) 92222-7777</td>
            <td>Dermatologia</td>
          </tr>
          <tr>
            <td>João Pedro</td>
            <td>31</td>
            <td>(19) 91111-8888</td>
            <td>Odontologia</td>
          </tr>
          <tr>
            <td>Karen Silva</td>
            <td>44</td>
            <td>(95) 99999-1111</td>
            <td>Revisão anual</td>
          </tr>
          <tr>
            <td>Lucas Martins</td>
            <td>38</td>
            <td>(48) 98888-2222</td>
            <td>Fisioterapia</td>
          </tr>
          <tr>
            <td>Maria Oliveira</td>
            <td>56</td>
            <td>(27) 97777-3333</td>
            <td>Cardiologia</td>
          </tr>
          <tr>
            <td>Nicolas Ramos</td>
            <td>22</td>
            <td>(62) 96666-4444</td>
            <td>Primeira consulta</td>
          </tr>
          <tr>
            <td>Olívia Barbosa</td>
            <td>40</td>
            <td>(84) 95555-5555</td>
            <td>Exames pendentes</td>
          </tr>
          <tr>
            <td>Paulo Henrique</td>
            <td>36</td>
            <td>(47) 94444-6666</td>
            <td>Retorno marcado</td>
          </tr>
          <tr>
            <td>Rafaela Moura</td>
            <td>28</td>
            <td>(86) 93333-7777</td>
            <td>Odontologia</td>
          </tr>
          <tr>
            <td>Sérgio Almeida</td>
            <td>53</td>
            <td>(98) 92222-8888</td>
            <td>Especialista</td>
          </tr>
          <tr>
            <td>Thiago Lopes</td>
            <td>47</td>
            <td>(67) 91111-9999</td>
            <td>Check-up</td>
          </tr>
          <tr>
            <td>Vanessa Freitas</td>
            <td>30</td>
            <td>(63) 90000-0000</td>
            <td>Revisão anual</td>
          </tr>
        </tbody>
      </table>
    </main>
  </div>
</body>

</html>