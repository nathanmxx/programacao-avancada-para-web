class Veiculo:
    def __init__(self):
        self.__idVeiculo = None
        self.__placa = None
        self.__modelo = None
        self.__cor = None
        self.__idMorador = None

    @property
    def idVeiculo(self):
        return self.__idVeiculo

    @idVeiculo.setter
    def idVeiculo(self, value):
        try:
            parsed = int(value)
        except (ValueError, TypeError):
            raise ValueError("idVeiculo deve ser um numero inteiro.")
        if parsed <= 0:
            raise ValueError("idVeiculo deve ser maior que zero.")
        self.__idVeiculo = parsed

    @property
    def placa(self):
        return self.__placa

    @placa.setter
    def placa(self, value):
        if not isinstance(value, str):
            raise ValueError("placa deve ser uma string.")
        placa = value.strip().upper()
        if len(placa) < 7 or len(placa) > 10:
            raise ValueError("placa deve ter de 7 a 10 caracteres.")
        self.__placa = placa

    @property
    def modelo(self):
        return self.__modelo

    @modelo.setter
    def modelo(self, value):
        if not isinstance(value, str):
            raise ValueError("modelo deve ser uma string.")
        modelo = value.strip()
        if len(modelo) < 2:
            raise ValueError("modelo deve ter pelo menos 2 caracteres.")
        self.__modelo = modelo

    @property
    def cor(self):
        return self.__cor

    @cor.setter
    def cor(self, value):
        if not isinstance(value, str):
            raise ValueError("cor deve ser uma string.")
        cor = value.strip()
        if len(cor) < 3:
            raise ValueError("cor deve ter pelo menos 3 caracteres.")
        self.__cor = cor

    @property
    def idMorador(self):
        return self.__idMorador

    @idMorador.setter
    def idMorador(self, value):
        try:
            parsed = int(value)
        except (ValueError, TypeError):
            raise ValueError("idMorador deve ser um numero inteiro.")
        if parsed <= 0:
            raise ValueError("idMorador deve ser maior que zero.")
        self.__idMorador = parsed
