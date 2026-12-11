class Apartamento:
    def __init__(self):
        self.__idApartamento = None
        self.__numero = None
        self.__bloco = None
        self.__andar = None
        self.__area = None

    @property
    def idApartamento(self):
        return self.__idApartamento

    @idApartamento.setter
    def idApartamento(self, value):
        try:
            parsed = int(value)
        except (ValueError, TypeError):
            raise ValueError("idApartamento deve ser um numero inteiro.")
        if parsed <= 0:
            raise ValueError("idApartamento deve ser maior que zero.")
        self.__idApartamento = parsed

    @property
    def numero(self):
        return self.__numero

    @numero.setter
    def numero(self, value):
        if not isinstance(value, str):
            raise ValueError("numero deve ser uma string.")
        numero = value.strip()
        if len(numero) < 1 or len(numero) > 10:
            raise ValueError("numero deve ter de 1 a 10 caracteres.")
        self.__numero = numero

    @property
    def bloco(self):
        return self.__bloco

    @bloco.setter
    def bloco(self, value):
        if not isinstance(value, str):
            raise ValueError("bloco deve ser uma string.")
        bloco = value.strip()
        if len(bloco) < 1 or len(bloco) > 10:
            raise ValueError("bloco deve ter de 1 a 10 caracteres.")
        self.__bloco = bloco

    @property
    def andar(self):
        return self.__andar

    @andar.setter
    def andar(self, value):
        try:
            parsed = int(value)
        except (ValueError, TypeError):
            raise ValueError("andar deve ser um numero inteiro.")
        if parsed < 0:
            raise ValueError("andar nao pode ser negativo.")
        self.__andar = parsed

    @property
    def area(self):
        return self.__area

    @area.setter
    def area(self, value):
        try:
            parsed = float(value)
        except (ValueError, TypeError):
            raise ValueError("area deve ser um numero.")
        if parsed <= 0:
            raise ValueError("area deve ser maior que zero.")
        self.__area = parsed
