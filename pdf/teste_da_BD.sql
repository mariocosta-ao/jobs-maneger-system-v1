create database Prototico;
use Prototico;

create table tipo_entidade(
id int primary key auto_increment,
nome varchar (30) not null,
status char
);

create table entidade(
id int primary key auto_increment,
nome varchar (30) not null,
email varchar (50) not null,
user varchar (30) not null,
senha varchar (10) not null,
status char,
img varchar (100) not null,
genero char
);

create table ent_dado_pessoal(
id int primary key auto_increment,
identificação int (14) not null,
provincia varchar (20) not null,
municipio varchar (20) not null,
data_nasc_data_criacao date,
contato int (9) not null,
estado_civil char,
sexo char not null,
nome_pai varchar (30),
nome_mae varchar (30),
detalhes varchar (100),
id_entidade int references entidade (id)
);

create table ent_dado_academico(
id int primary key auto_increment,
grau varchar (10) not null,
hab_literaria varchar (100) not null,
ano_de_conclusao int not null,
id_entidade int references entidade (id)
);

create table ent_form_profissional(
id int primary key auto_increment,
curso varchar (30) not null,
local varchar (30) not null,
ano date not null,
id_entidade int references entidade (id)
);

create table ent_exper_profissional(
id int primary key auto_increment,
area int references area (id),
data date,
local varchar (30) not null,
detalhes varchar (100) not null,
id_entidade int references entidade (id)
);

create table vaga(
id int primary key auto_increment,
nome varchar (30) not null,
experiencia varchar (100) not null,
trabalho varchar (100) not null,
competencia varchar (100) not null,
contacto int (9) not null,
email varchar (30) not null,
n_vagas int not null,
id_entidade int references entidade (id),
id_area int references areaa (id)
);

create table areaa(
id int primary key auto_increment,
nome varchar (30) not null,
status char,
id_entidade int references entidade (id),
id_vaga int references vaga (id)
);

create table candidatura(
id int primary key auto_increment,
data date,
id_entidade int references entidade (id),
id_vaga int references vaga (id)
);

describe entidade;
select * from entidade;