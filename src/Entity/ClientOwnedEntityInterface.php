<?php

namespace App\Entity;

interface ClientOwnedEntityInterface
{
    public function setClient(Client $client): self;

    public function getClient(): ?Client;
}