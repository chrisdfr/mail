<?php

/**
 * Contact.php
 * @Auteur: Christophe Dufour
 */

declare(strict_types=1);

namespace ChrisDfr\Mail;

use ChrisDfr\ConfigJSON\ConfigJSON;
use ChrisDfr\ConfigJSON\Exception\InvalidJsonException;
use Exception;
use SplFileObject;

class Contact extends ConfigJSON
{
    /**
     * Nom du fichier des contacts
     */
    protected string $filename;

    /**
     * Copie du tableau des contact
     */
    protected array $settingOrg = [];

    /**
     * Constructeur
     * 
     * @param string $filename
     * Le chemin vers le fichier json à lire
     */
    public function __construct(string $filename)
    {
        parent::__construct($filename);

        $this->filename = $filename;
        $this->settingOrg = $this->setting;
        $this->analyse();
    }

    /**
     * 
     */
    public function analyse(): void
    {
        $error = false;

        foreach($this->setting as $key => $value) {
            if(!$this->contactValid($key)) {
                unset($this->setting[$key]);
                $error = true;
            }
        }

        if($error) {
            fwrite(STDERR, "Attention: Contact(s) invalide(s) dans le fichier de contact." . PHP_EOL);
        }
    }

    /**
     * Vérifie si un contact éxiste
     * 
     * @param string $nickname
     * Clé dans le tableau des paramètres
     * @return bool
     */
    public function contactExists(string $nickname): bool
    {
        return isset($this->setting[$nickname]);
    }

    /**
     * Retourne les données d'un contact
     * 
     * @param string $nickname
     * Clé dans le tableau des paramètres
     * @return array
     */
    public function getContact(string $nickname): array
    {
        return $this->setting[$nickname];
    }

    /**
     * Vérifie si un contact est valide
     * 
     * @param string $nickname
     * Clé dans le tableau des paramètres
     * @return bool
     */
    public function contactValid(string $nickname): bool
    {
        return !empty($this->setting[$nickname]['email']) && isset($this->setting[$nickname]['name']) && filter_var($this->setting[$nickname]['email'], FILTER_VALIDATE_EMAIL);
    }

    /**
     * Retourne le contact sous forme de chaine
     * 
     * @param string $nickname
     * Clé dans le tableau des paramètres
     * @return string|false
     */
    public function asString(string $nickname): string|false
    {
        if($this->contactValid($nickname)) {
            if(empty($this->setting[$nickname]['name'])) {
                return $this->setting[$nickname]['email'];
            }

            return $this->setting[$nickname]['name'] . ' (' . $this->setting[$nickname]['email'] . ')';
        }

        return false;
    }

    /**
     * Verifie les données d'un nouveau contact
     * 
     * @param string $nickname
     * Surnom du contact
     * @param string $email
     * Email du contact
     * @param string $name
     * Nom clomplet du contact
     * @throws Exception
     * @return void
     */
    public function addContact(string $nickname, string $email, string $name = ''): void
    {
        $pattern = '#^[a-zA-Z][a-zA-Z0-9]+$#';

        if(!preg_match($pattern, $nickname)) {
            throw new Exception("Format du surnon invalide -- $nickname");
        }

        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Format d'adresse email invalide -- $email");
        }

        $this->settingOrg[$nickname] = [
            'email' => $email,
            'name' => $name
        ];

        $this->write();
    }

    /**
     * Ecrit le tableau des contact dans le fichier
     *
     * @throws InvalidJsonException 
     * @throws Exception
     * @return void
     */
    private function write(): void
    {
        $file = new SplFileObject($this->filename, "w");

        if(!$json = json_encode($this->settingOrg, JSON_PRETTY_PRINT)) {
            throw new InvalidJsonException("Erreur d'encodage JSON: " . $this->jsonErrorMsg());
        }

        if(!$file->fwrite($json)) {
            throw new Exception("Erreur lors de l'écritune du fichier: " . basename($this->filename));
        }
    }
}
