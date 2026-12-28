namespace DeliveryDomain.Classes.Shipment
{

    using DeliveryDomain.Enums;
    using DeliveryDomain.Classes.Parcel;

    public class Shipment
    {
        private string Sender;
        private string Receiver;
        private float Distance;
        private List<Parcel> Parcels = new List<Parcel>();
        private DeliveryTariff Tariff { get; }
        private string Courier;
        private ShipmentStatus Status { get; }

        public Shipment(
        string sender,
        string receiver,
        float distance)
        {
            Sender = sender;
            Receiver = receiver;
            Distance = distance;
            Status = ShipmentStatus.Created;
        }

    }
}