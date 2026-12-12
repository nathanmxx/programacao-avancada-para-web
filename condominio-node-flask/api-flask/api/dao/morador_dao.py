from api.model.morador import Morador


class MoradorDAO:
    def __init__(self, database_dependency):
        print("MoradorDAO.__init__()")
        self.__database = database_dependency

    def create(self, objMorador: Morador) -> int:
        SQL = ("INSERT INTO moradores (nomeMorador, cpf, email, telefone, idApartamento) "
               "VALUES (%s, %s, %s, %s, %s);")
        params = (objMorador.nomeMorador, objMorador.cpf, objMorador.email,
                  objMorador.telefone, objMorador.idApartamento)

        with self.__database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(SQL, params)
                conn.commit()
                insert_id = cursor.lastrowid

        if not insert_id:
            raise Exception("Falha ao inserir morador")

        print("MoradorDAO.create()")
        return insert_id

    def delete(self, objMorador: Morador) -> bool:
        SQL = "DELETE FROM moradores WHERE idMorador = %s;"
        params = (objMorador.idMorador,)

        with self.__database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(SQL, params)
                conn.commit()
                affected = cursor.rowcount

        print("MoradorDAO.delete()")
        return affected > 0

    def update(self, objMorador: Morador) -> bool:
        SQL = ("UPDATE moradores SET nomeMorador = %s, cpf = %s, email = %s, "
               "telefone = %s, idApartamento = %s WHERE idMorador = %s;")
        params = (objMorador.nomeMorador, objMorador.cpf, objMorador.email,
                  objMorador.telefone, objMorador.idApartamento, objMorador.idMorador)

        with self.__database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(SQL, params)
                conn.commit()
                affected = cursor.rowcount

        print("MoradorDAO.update()")
        return affected > 0

    def findAll(self) -> list:
        SQL = """
            SELECT moradores.*, apartamentos.numero, apartamentos.bloco
            FROM moradores
            JOIN apartamentos ON apartamentos.idApartamento = moradores.idApartamento
            ORDER BY moradores.nomeMorador;"""

        with self.__database.get_connection() as conn:
            with conn.cursor(dictionary=True) as cursor:
                cursor.execute(SQL)
                resultados = cursor.fetchall()

        print("MoradorDAO.findAll() ->", len(resultados), "registros")
        return resultados

    def findById(self, idMorador: int):
        resultados = self.findByField("idMorador", idMorador)
        print("MoradorDAO.findById()")
        return resultados[0] if resultados else None

    def findByField(self, field: str, value) -> list:
        allowed_fields = ["idMorador", "nomeMorador", "cpf", "email", "idApartamento"]
        if field not in allowed_fields:
            raise ValueError("Campo invalido para busca: " + field)

        SQL = "SELECT * FROM moradores WHERE " + field + " = %s;"
        params = (value,)

        with self.__database.get_connection() as conn:
            with conn.cursor(dictionary=True) as cursor:
                cursor.execute(SQL, params)
                resultados = cursor.fetchall()

        print("MoradorDAO.findByField()")
        return resultados
