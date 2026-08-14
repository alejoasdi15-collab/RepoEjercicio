CREATE DATABASE apologym;
USE apologym;

create table usuarios (
    id int AUTO_INCREMENT primary key,
    documento int ,
    nombres varchar(50),
    apellidos varchar(50),
    sexo varchar(20),
    correo varchar(50),
    tel int
    

)
INSERT INTO `usuarios` (`id`, `documento`, `nombres`, `apellidos`, `sexo`, `correo`, `tel`) VALUES
('1', '10000001', 'Valentina', 'Ríos', 'Femenino', 'valen.rios@gmail.com', '3201112233'),
('2', '10000002', 'Sebastián', 'Mejía', 'Masculino', 'sebmejia@hotmail.com', '3002223344'),
('3', '10000003', 'Camila', 'Ortiz', 'Femenino', 'camila.ortiz@yahoo.com', '3113334455'),
('4', '10000004', 'Tomás', 'Herrera', 'Masculino', 'tomas.herrera@outlook.com', '3124445566'),
('5', '10000005', 'Isabela', 'Castaño', 'Femenino', 'isacast@gmail.com', '3135556677'),
('6', '10000006', 'Mateo', 'Zapata', 'Masculino', 'mateoz@gmail.com', '3146667788'),
('7', '10000007', 'Luciana', 'Montoya', 'Femenino', 'lucimontoya@gmail.com', '3157778899');
