<?php

namespace App\Models\Concerns;

use App\Models\PersonalAccessToken;
use App\Http\Support\Str;

/**
 * @mixin \App\Models\Model
 */
trait HasApiTokens
{
    /**
     * The current access token for the authentication user.
     *
     * @var \App\Models\PersonalAccessToken
     */
    protected $accessToken;

    /**
     * Get the access tokens that belong to the model.
     *
     * @return \App\Models\Relations\HasMany
     */
    public function tokens()
    {
        return $this->hasMany(PersonalAccessToken::class, 'tokenable_id');
    }

    /**
     * Determine if the current API token has a given scope.
     *
     * @param  string  $ability
     * @return bool
     */
    public function tokenCan($ability)
    {
        return $this->accessToken && $this->accessToken->can($ability);
    }

    /**
     * Create a new personal access token for the user.
     *
     * @param  string  $name
     * @param  array  $abilities
     * @return \App\Models\PersonalAccessToken
     */
    public function createToken($name, array $abilities = ['*'])
    {
        $token = new PersonalAccessToken([
            'tokenable_type' => static::class,
            'tokenable_id' => $this->getKey(),
            'name' => $name,
            'token' => hash('sha256', $plainTextToken = Str::random(80)),
            'abilities' => $abilities,
            'last_used_at' => null,
        ]);

        $token->save();

        return new NewAccessToken($token, $token->getKey().'|'.$plainTextToken);
    }

    /**
     * Get the access token currently associated with the user.
     *
     * @return \App\Models\PersonalAccessToken|null
     */
    public function currentAccessToken()
    {
        return $this->accessToken;
    }

    /**
     * Set the current access token for the user.
     *
     * @param  \App\Models\PersonalAccessToken  $accessToken
     * @return $this
     */
    public function withAccessToken($accessToken)
    {
        $this->accessToken = $accessToken;

        return $this;
    }

    /**
     * Get the access token that matches the given token.
     *
     * @param  string  $token
     * @return \App\Models\PersonalAccessToken|null
     */
    public function getTokenById($id)
    {
        return $this->tokens()->where('id', $id)->first();
    }

    /**
     * Revoke the given token.
     *
     * @param  \App\Models\PersonalAccessToken  $token
     * @return bool
     */
    public function revokeToken($token)
    {
        return $token->delete();
    }

    /**
     * Revoke all of the user's tokens.
     *
     * @return int
     */
    public function revokeAllTokens()
    {
        return $this->tokens()->delete();
    }

    /**
     * Revoke the user's tokens by their IDs.
     *
     * @param  array  $ids
     * @return int
     */
    public function revokeTokensByIds(array $ids)
    {
        return $this->tokens()->whereIn('id', $ids)->delete();
    }

    /**
     * Revoke the user's tokens by their names.
     *
     * @param  string|array  $name
     * @return int
     */
    public function revokeTokensByName($name)
    {
        return $this->tokens()->whereIn('name', (array) $name)->delete();
    }

    /**
     * Get the token instance for the current request.
     *
     * @return \App\Models\PersonalAccessToken|null
     */
    public function token()
    {
        return $this->accessToken;
    }

    /**
     * Get the access token that matches the given token.
     *
     * @param  string  $token
     * @return \App\Models\PersonalAccessToken|null
     */
    public function resolveToken($token)
    {
        if (strpos($token, '|') === false) {
            return $this->tokens()->where('token', hash('sha256', $token))->first();
        }

        [$id, $token] = explode('|', $token, 2);

        if ($instance = $this->getTokenById($id)) {
            return hash_equals($instance->token, hash('sha256', $token)) ? $instance : null;
        }

        return null;
    }
}

/**
 * A class representing a new access token.
 */
class NewAccessToken
{
    /**
     * The access token instance.
     *
     * @var \App\Models\PersonalAccessToken
     */
    public $accessToken;

    /**
     * The plain text version of the token.
     *
     * @var string
     */
    public $plainTextToken;

    /**
     * Create a new access token result.
     *
     * @param  \App\Models\PersonalAccessToken  $accessToken
     * @param  string  $plainTextToken
     * @return void
     */
    public function __construct($accessToken, $plainTextToken)
    {
        $this->accessToken = $accessToken;
        $this->plainTextToken = $plainTextToken;
    }

    /**
     * Get the access token.
     *
     * @return \App\Models\PersonalAccessToken
     */
    public function accessToken()
    {
        return $this->accessToken;
    }

    /**
     * Get the plain text token.
     *
     * @return string
     */
    public function plainTextToken()
    {
        return $this->plainTextToken;
    }

    /**
     * Convert the token to a string.
     *
     * @return string
     */
    public function __toString()
    {
        return $this->plainTextToken;
    }
}
