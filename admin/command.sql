drop table if exists db_users;
create table db_users(
    id int auto_increment primary key,
    name varchar(100)
)

insert into db_users (name) values("Tanjila Islam");
alter table db_users modify phone varchar(20);