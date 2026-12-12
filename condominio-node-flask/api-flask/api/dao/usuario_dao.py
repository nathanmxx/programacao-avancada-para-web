import bcrypt

from api.model.usuario import Usuario


class UsuarioDAO:
    def __init__(self, database_dependency):
        print("UsuarioDAO.__init__()")
        self.__database = database_dependency

    def create(self, objUsuario: Usuario) -> int:
        senha_hash = bcrypt.hashpw(objUsuario.senha.encode("utf-8"), bcrypt.gensalt(12))

        SQL = "INSERT INTO usuarios (nomeUsuario, email, senha) VALUES (%s, %s, %s);"
        params = (objUsuario.nomeUsuario, objUsuario.email, senha_hash.decode("utf-8"))

        with self.__database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(SQL, params)
                conn.commit()
                insert_id = cursor.lastrowid

        if not insert_id:
            raise Exception("Falha ao inserir usuario")

        print("UsuarioDAO.create()")
        return insert_id

    def delete(self, objUsuario: Usuario) -> bool:
        SQL = "DELETE FROM usuarios WHERE idUsuario = %s;"
        params = (objUsuario.idUsuario,)

        with self.__database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(SQL, params)
                conn.commit()
                affected = cursor.rowcount

        print("UsuarioDAO.delete()")
        return affected > 0

    def update(self, objUsuario: Usuario) -> bool:
        if objUsuario.senha:
            senha_hash = bcrypt.hashpw(objUsuario.senha.encode("utf-8"), bcrypt.gensalt(12))
            SQL = "UPDATE usuarios SET nomeUsuario = %s, email = %s, senha = %s WHERE idUsuario = %s;"
            params = (objUsuario.nomeUsuario, objUsuario.email,
                      senha_hash.decode("utf-8"), objUsuario.idUsuario)
        else:
            SQL = "UPDATE usuarios SET nomeUsuario = %s, email = %s WHERE idUsuario = %s;"
            params = (objUsuario.nomeUsuario, objUsuario.email, objUsuario.idUsuario)

        with self.__database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(SQL, params)
                conn.commit()
                affected = cursor.rowcount

        print("UsuarioDAO.update()")
        return affected > 0

    def findAll(self) -> list:
        SQL = "SELECT idUsuario, nomeUsuario, email FROM usuarios ORDER BY nomeUsuario;"

        with self.__database.get_connection() as conn:
            with conn.cursor(dictionary=True) as cursor:
                cursor.execute(SQL)
                resultados = cursor.fetchall()

        print("UsuarioDAO.findAll() ->", len(resultados), "registros")
        return resultados

    def findById(self, idUsuario: int):
        resultados = self.findByField("idUsuario", idUsuario)
        print("UsuarioDAO.findById()")
        return resultados[0] if resultados else None

    def findByField(self, field: str, value) -> list:
        allowed_fields = ["idUsuario", "nomeUsuario", "email"]
        if field not in allowed_fields:
            raise ValueError("Campo invalido para busca: " + field)

        SQL = ("SELECT idUsuario, nomeUsuario, email FROM usuarios WHERE "
               + field + " = %s;")
        params = (value,)

        with self.__database.get_connection() as conn:
            with conn.cursor(dictionary=True) as cursor:
                cursor.execute(SQL, params)
                resultados = cursor.fetchall()

        print("UsuarioDAO.findByField()")
        return resultados

    def login(self, objUsuario: Usuario):
        SQL = "SELECT idUsuario, nomeUsuario, email, senha FROM usuarios WHERE email = %s;"
        params = (objUsuario.email,)

        with self.__database.get_connection() as conn:
            with conn.cursor(dictionary=True) as cursor:
                cursor.execute(SQL, params)
                resultados = cursor.fetchall()

        if len(resultados) == 0:
            print("Email nao encontrado")
            return None

        usuario_db = resultados[0]

        senha_valida = bcrypt.checkpw(
            objUsuario.senha.encode("utf-8"),
            usuario_db["senha"].encode("utf-8")
        )

        if not senha_valida:
            print("Senha invalida")
            return None

        usuario = Usuario()
        usuario.idUsuario = usuario_db["idUsuario"]
        usuario.nomeUsuario = usuario_db["nomeUsuario"]
        usuario.email = usuario_db["email"]

        print("UsuarioDAO.login()")
        return usuario
