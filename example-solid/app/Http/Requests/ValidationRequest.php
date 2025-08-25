<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ValidationRequest extends FormRequest
{
  /**
   * Determine if the user is authorized to make this request.
   *
   * @return bool
   */
  public function authorize()
  {
    return true;
  }

  protected function failedValidation(Validator $validator)
  {
    // Puedes personalizar el mensaje y los errores aquí
    $errors = $validator->errors();

    // Construye tu respuesta de error personalizada
    // Esto imitará el formato de tu método $this->errorException()
    throw new HttpResponseException(response()->json([
      'success' => false,
      'message' => 'Validation Failed', // O un mensaje más específico
      'errors' => $errors->messages(), // Obtiene los mensajes de error
    ], 400)); // Cambia el código de estado a 400
  }
}