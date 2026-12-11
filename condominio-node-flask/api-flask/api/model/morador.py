class Morador:
    def __init__(self):
        self.__idMorador = None
        self.__nomeMorador = None
        self.__cpf = None
        self.__email = None
        self.__telefone = ""
        self.__idApartamento = None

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

    @property
    def nomeMorador(self):
        return self.__nomeMorador

    @nomeMorador.setter
    def nomeMorador(self, value):
        if not isinstance(value, str):
            raise ValueError("nomeMorador deve ser uma string.")
        nome = value.strip()
        if len(nome) < 3:
            raise ValueError("nomeMorador deve ter pelo menos 3 caracteres.")
        self.__nomeMorador = nome

    @property
    def cpf(self):
        return self.__cpf

    @cpf.setter
    def cpf(self, value):
        if not isinstance(value, str):
            raise ValueError("cpf deve ser uma string.")
        cpf = value.strip()
        if len(cpf) < 11:
            raise ValueError("cpf deve ter pelo menos 11 caracteres.")
        self.__cpf = cpf

    @property
    def email(self):
        return self.__email

    @email.setter
    def email(self, value):
        if not isinstance(value, str):
            raise ValueError("email deve ser uma string.")
        email = value.strip()
        if len(email) < 5 or "@" not in email:
            raise ValueError("email invalido.")
        self.__email = email

    @property
    def telefone(self):
        return self.__telefone

    @telefone.setter
    def telefone(self, value):
        if value is None or value == "":
            self.__telefone = ""
            return
        if not isinstance(value, str):
            raise ValueError("telefone deve ser uma string.")
        self.__telefone = value.strip()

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
