class ErrorResponse(Exception):
    def __init__(self, http_code: int, message: str, error=None):
        super().__init__(message)
        self.__http_code = http_code
        self.__message = message
        self.__error = error

    @property
    def http_code(self):
        return self.__http_code

    @property
    def message(self):
        return self.__message

    @property
    def error(self):
        return self.__error
