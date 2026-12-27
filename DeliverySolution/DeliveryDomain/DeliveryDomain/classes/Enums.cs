namespace DeliveryDomain.Enums
{
    public enum ParcelCategory
    {
        Standard,
        Fragile,
        Perishable,
        Oversized
    }

    public enum ShipmentStatus
    {
        Created,
        Paid,
        Assigned,
        InTransit,
        Delivered,
        Cancelled

    }

    public enum TransportType
    {
        Pedestrian,
        Car,
        Truck
    }

    public enum DeliveryTariff
    {
        Economy,
        Standard,
        Express
    }
}
