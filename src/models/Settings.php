<?php

namespace ometra\craftometra\models;

use Craft;
use craft\base\Model;
use craft\behaviors\EnvAttributeParserBehavior;
use craft\helpers\App;

/**
 * Ometra settings.
 */
class Settings extends Model
{
    /** The snippet, script URL or site token, or an environment variable. */
    public string $token = '';

    /** Whether to skip people who can open the control panel. */
    public bool $skipCpUsers = true;

    /** Whether to skip everyone who is logged in. */
    public bool $skipAllUsers = false;

    /** Paths to leave out, one per line. `*` is a wildcard. */
    public string $excludedPaths = '';

    public function setAttributes($values, $safeOnly = true): void
    {
        // Keep only the token when someone pastes the whole snippet.
        if (is_array($values) && isset($values['token']) && is_string($values['token'])) {
            $token = trim($values['token']);
            $values['token'] = self::parseToken($token) ?: $token;
        }
        parent::setAttributes($values, $safeOnly);
    }

    /**
     * Returns the token to use, or an empty string if there isn't a valid one.
     */
    public function getParsedToken(): string
    {
        return self::parseToken((string)App::parseEnv($this->token));
    }

    public function isExcludedPath(string $path): bool
    {
        $path = mb_strtolower(trim($path, '/'));

        foreach (preg_split('/\R/', $this->excludedPaths) ?: [] as $pattern) {
            $pattern = trim($pattern);
            if ($pattern === '') {
                continue;
            }
            $regex = str_replace('\*', '.*', preg_quote(mb_strtolower(trim($pattern, '/')), '#'));
            if (preg_match("#\A$regex\z#u", $path)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Reads a site token out of a token, a script URL or the whole snippet.
     */
    public static function parseToken(string $value): string
    {
        $value = trim($value);
        if (preg_match('#https://ometra\.io/js/([A-Za-z0-9_-]{4,128})\.js#', $value, $match)) {
            return $match[1];
        }
        return preg_match('/\A[A-Za-z0-9_-]{4,128}\z/', $value) ? $value : '';
    }

    protected function defineBehaviors(): array
    {
        return [
            'parser' => [
                'class' => EnvAttributeParserBehavior::class,
                'attributes' => ['token'],
            ],
        ];
    }

    protected function defineRules(): array
    {
        return [
            ['token', 'validateToken'],
            [['skipCpUsers', 'skipAllUsers'], 'boolean'],
            ['excludedPaths', 'string'],
        ];
    }

    public function validateToken(string $attribute): void
    {
        // An environment variable may only exist on some environments.
        if ($this->token === '' || str_starts_with($this->token, '$')) {
            return;
        }
        if ($this->getParsedToken() === '') {
            $this->addError($attribute, Craft::t('ometra', 'That does not look like an Ometra snippet. Copy it from Settings, then Install, in your Ometra dashboard.'));
        }
    }
}
