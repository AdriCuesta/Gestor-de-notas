<?php
class Note{
    private string $uuid;
    private string $title;
    private string $content;
    private string $updated;
    
    public function __construct(string $title,string $content){
        $this->uuid = bin2hex(random_bytes(16));
        $this->title = $title;
        $this->content = $content;
        $this->updated = date('d-m-Y H:i:s');
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function setUuid(string $uuid): self
    {
        $this->uuid = $uuid;

        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): self
    {
        $this->title = $title;

        return $this;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): self
    {
        $this->content = $content;

        return $this;
    }

    public function getUpdated(): string
    {
        return $this->updated;
    }

    public function setUpdated(string $updated): self
    {
        $this->updated = $updated;

        return $this;
    }
}

?>