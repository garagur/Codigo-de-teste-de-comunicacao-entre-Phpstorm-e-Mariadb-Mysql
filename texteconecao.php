<?php
/*esse codigo é copiar e colar que funciona, obvio que precisa que as informacoes de $host ate $dbname sejam preenchidas para funcionar, alem disso ele tambem indica o erro (nao de maneira profunda) no 
"echo "Erro na conexão: " . $e->getMessage();" para instalacao e se caso nao estiver funcionando a conexao eu recomendo dar uma olhada no php.ini dentro da pasta onde o php foi instalado para ver se as
funcoes que permite a conexaocom banco de dados estao ativas, caso nao tiver as funcoes que vc irar ativar(tirar o ; do incio delas por exempo ";ativo" para "ativo") sao as: 
extension=fileinfo
extension=intl
extension=mbstring
extension=mysqli
extension=openssl
extension=pdo_mysql
extension=pdo_sqlite
extension=sqlite3
extension=sqlite3
CASO DENTRO DO DIRETORIO QUE FOI INSTALADO O PHP NAO TIVER PHP.INI VOCE VAI PRECISAR APENAS COPIAR O PHP.INI-DEVELOPMENT E RENOMEAR A COPIA PARA PHP.INI E FAZER AS ALTERACOES ACIMA
*/essa parte é as informacoes do banco de dados que sera ultilizados para expecificar qual sgbd sera conectado
$host = "127.0.0.1"; // pode ser chamado tambem de localhost
$user = "root"; //nome do usuario
$password = ""; //senha do banco de dados *eu  recomendo colocar um usuario e senha quando for instalar o mariadb/mysql para que nao ocorra bugs de nao ser possivel conectar 
$dbname = ""; // esse vai ser o nome da tabela 

// DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

// Opções do PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $password, $options);
    echo "Conexão com o MariaDB bem-sucedida!";
} catch (PDOException $e) {
    echo "Erro na conexão: " . $e->getMessage(); // apresenta a mesagem e o erro que deu (em bora nao seja de maneira profunda)
}
?>
