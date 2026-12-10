import os
from mysql.connector import pooling


class MysqlDatabase:
    __pool = None

    @staticmethod
    def get_pool():
        if MysqlDatabase.__pool is None:
            MysqlDatabase.__pool = pooling.MySQLConnectionPool(
                pool_name="condominio_pool",
                pool_size=5,
                host=os.environ.get("DB_HOST", "127.0.0.1"),
                user=os.environ.get("DB_USER", "root"),
                password=os.environ.get("DB_PASSWORD", ""),
                database=os.environ.get("DB_NAME", "condominio_db"),
                port=int(os.environ.get("DB_PORT", "3306"))
            )
            print("Conectado ao MySQL com sucesso!")
        return MysqlDatabase.__pool

    def get_connection(self):
        return MysqlDatabase.get_pool().get_connection()
