
<?php

class Order
{
    public string $customer;
    public string $email;
    public string $phone;
    public string $address;
    public int $id;
    public string $created;
    public array $items;

    public function __construct(
        string $customer,
        string $email,
        string $phone,
        string $address,
        array $items,
        int $id = 0,
        string $created = ''
    ) {
        $this->customer = $customer;
        $this->email = $email;
        $this->phone = $phone;
        $this->address = $address;
        $this->items = $items;
        $this->id = $id;
        $this->created = $created;
    }
}
