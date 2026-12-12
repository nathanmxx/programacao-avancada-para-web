from api.model.apartamento import Apartamento


class ApartamentoDAO:
    def __init__(self, database_dependency):
        print("ApartamentoDAO.__init__()")
        self.__database = database_dependency

    def create(self, objApartamento: Apartamento) -> int:
        SQL = "INSERT INTO apartamentos (numero, bloco, andar, area) VALUES (%s, %s, %s, %s);"
        params = (objApartamento.numero, objApartamento.bloco,
                  objApartamento.andar, objApartamento.area)

        with self.__database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(SQL, params)
                conn.commit()
                insert_id = cursor.lastrowid

        if not insert_id:
            raise Exception("Falha ao inserir apartamento")

        print("ApartamentoDAO.create()")
        return insert_id

    def delete(self, objApartamento: Apartamento) -> bool:
        SQL = "DELETE FROM apartamentos WHERE idApartamento = %s;"
        params = (objApartamento.idApartamento,)

        with self.__database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(SQL, params)
                conn.commit()
                affected = cursor.rowcount

        print("ApartamentoDAO.delete()")
        return affected > 0

    def update(self, objApartamento: Apartamento) -> bool:
        SQL = ("UPDATE apartamentos SET numero = %s, bloco = %s, andar = %s, area = %s "
               "WHERE idApartamento = %s;")
        params = (objApartamento.numero, objApartamento.bloco, objApartamento.andar,
                  objApartamento.area, objApartamento.idApartamento)

        with self.__database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(SQL, params)
                conn.commit()
                affected = cursor.rowcount

        print("ApartamentoDAO.update()")
        return affected > 0

    def findAll(self) -> list:
        SQL = "SELECT * FROM apartamentos ORDER BY bloco, numero;"

        with self.__database.get_connection() as conn:
            with conn.cursor(dictionary=True) as cursor:
                cursor.execute(SQL)
                resultados = cursor.fetchall()

        print("ApartamentoDAO.findAll() ->", len(resultados), "registros")
        return self.converter_area(resultados)

    def findById(self, idApartamento: int):
        resultados = self.findByField("idApartamento", idApartamento)
        print("ApartamentoDAO.findById()")
        return resultados[0] if resultados else None

    def findByField(self, field: str, value) -> list:
        allowed_fields = ["idApartamento", "numero", "bloco", "andar"]
        if field not in allowed_fields:
            raise ValueError("Campo invalido para busca: " + field)

        SQL = "SELECT * FROM apartamentos WHERE " + field + " = %s;"
        params = (value,)

        with self.__database.get_connection() as conn:
            with conn.cursor(dictionary=True) as cursor:
                cursor.execute(SQL, params)
                resultados = cursor.fetchall()

        print("ApartamentoDAO.findByField()")
        return self.converter_area(resultados)

    def converter_area(self, resultados: list) -> list:
        for linha in resultados:
            if linha.get("area") is not None:
                linha["area"] = float(linha["area"])
        return resultados
