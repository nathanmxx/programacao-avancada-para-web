from api.model.veiculo import Veiculo


class VeiculoDAO:
    def __init__(self, database_dependency):
        print("VeiculoDAO.__init__()")
        self.__database = database_dependency

    def create(self, objVeiculo: Veiculo) -> int:
        SQL = "INSERT INTO veiculos (placa, modelo, cor, idMorador) VALUES (%s, %s, %s, %s);"
        params = (objVeiculo.placa, objVeiculo.modelo, objVeiculo.cor, objVeiculo.idMorador)

        with self.__database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(SQL, params)
                conn.commit()
                insert_id = cursor.lastrowid

        if not insert_id:
            raise Exception("Falha ao inserir veiculo")

        print("VeiculoDAO.create()")
        return insert_id

    def delete(self, objVeiculo: Veiculo) -> bool:
        SQL = "DELETE FROM veiculos WHERE idVeiculo = %s;"
        params = (objVeiculo.idVeiculo,)

        with self.__database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(SQL, params)
                conn.commit()
                affected = cursor.rowcount

        print("VeiculoDAO.delete()")
        return affected > 0

    def update(self, objVeiculo: Veiculo) -> bool:
        SQL = ("UPDATE veiculos SET placa = %s, modelo = %s, cor = %s, idMorador = %s "
               "WHERE idVeiculo = %s;")
        params = (objVeiculo.placa, objVeiculo.modelo, objVeiculo.cor,
                  objVeiculo.idMorador, objVeiculo.idVeiculo)

        with self.__database.get_connection() as conn:
            with conn.cursor() as cursor:
                cursor.execute(SQL, params)
                conn.commit()
                affected = cursor.rowcount

        print("VeiculoDAO.update()")
        return affected > 0

    def findAll(self) -> list:
        SQL = """
            SELECT veiculos.*, moradores.nomeMorador
            FROM veiculos
            JOIN moradores ON moradores.idMorador = veiculos.idMorador
            ORDER BY veiculos.placa;"""

        with self.__database.get_connection() as conn:
            with conn.cursor(dictionary=True) as cursor:
                cursor.execute(SQL)
                resultados = cursor.fetchall()

        print("VeiculoDAO.findAll() ->", len(resultados), "registros")
        return resultados

    def findById(self, idVeiculo: int):
        resultados = self.findByField("idVeiculo", idVeiculo)
        print("VeiculoDAO.findById()")
        return resultados[0] if resultados else None

    def findByField(self, field: str, value) -> list:
        allowed_fields = ["idVeiculo", "placa", "modelo", "cor", "idMorador"]
        if field not in allowed_fields:
            raise ValueError("Campo invalido para busca: " + field)

        SQL = "SELECT * FROM veiculos WHERE " + field + " = %s;"
        params = (value,)

        with self.__database.get_connection() as conn:
            with conn.cursor(dictionary=True) as cursor:
                cursor.execute(SQL, params)
                resultados = cursor.fetchall()

        print("VeiculoDAO.findByField()")
        return resultados
