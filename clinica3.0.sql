create database dbclinica3
	CHARACTER SET utf8mb4
	COLLATE utf8mb4_unicode_ci;

use dbclinica3;

CREATE TABLE usuarios (
  id int auto_increment primary key,
  email varchar(120) not null unique,
  senha_hash varchar(255) not null,
  criado datetime not null default current_timestamp
);


create table pacientes(
	id int auto_increment primary key,
    nome varchar(100) not null,
    cpf char(11) not null unique,
    data_nascimento date null,
    telefone varchar(20) null,
    email varchar(120) null,
    endereco varchar(200) null,
    criado datetime not null default current_timestamp
);

create table medicos (
	id int auto_increment primary key,
    nome varchar(100) not null,
    crm varchar(20) not null unique,
    especialidade varchar(100),
	telefone varchar(20) null,
    email varchar(120) null,
    criado datetime not null default current_timestamp
);

create table consultas (
	id int auto_increment primary key,
    paciente_cpf varchar(11) NOT NULL,
    medico_crm varchar(20) NOT NULL,
    data_hora DATETIME NOT NULL,
    status ENUM('Marcada','Concluida','Cancelada') NOT NULL DEFAULT 'Marcada',
    observacoes TEXT NULL,
	criado DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_consultas_paciente (paciente_cpf),
	INDEX idx_consultas_medico (medico_crm),
	INDEX idx_consultas_data (data_hora)
);
