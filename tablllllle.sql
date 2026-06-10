drop table if exists user;
create table user (
id int auto_increment primary key,
name varchar(50), 
password varchar(50)
);




insert into user(name, password) Values("adam0", "adam1"), ("adam0", "adam1"), ("adam0", "adam1"), ("adam0", "adam1"), ("adam0", "adam1");