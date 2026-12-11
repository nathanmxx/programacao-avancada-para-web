class Usuario:
    def __init__(self):
        self.__idUsuario = None
        self.__nomeUsuario = None
        self.__email = None
        self.__senha = None

    @property
    def idUsuario(self):
        return self.__idUsuario

    @idUsuario.setter
    def idUsuario(self, value):
        try:
            parsed = int(value)
        except (ValueError, TypeError):
            raise ValueError("idUsuario deve ser um numero inteiro.")
        if parsed <= 0:
            raise ValueError("idUsuario deve ser maior que zero.")
        self.__idUsuario = parsed

    @property
    def nomeUsuario(self):
        return self.__nomeUsuario

    @nomeUsuario.setter
    def nomeUsuario(self, value):
        if not isinstance(value, str):
            raise ValueError("nomeUsuario deve ser uma string.")
        nome = value.strip()
        if len(nome) < 3:
            raise ValueError("nomeUsuario deve ter pelo menos 3 caracteres.")
        self.__nomeUsuario = nome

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
    def senha(self):
        return self.__senha

    @senha.setter
    def senha(self, value):
        if not isinstance(value, str):
            raise ValueError("senha deve ser uma string.")
        if len(value) < 6:
            raise ValueError("senha deve ter pelo menos 6 caracteres.")
        self.__senha = value
