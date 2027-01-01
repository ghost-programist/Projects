namespace DeliveryDomain.Classes.Shipment
{

    using DeliveryDomain.Enums;
    using DeliveryDomain.Classes.Parcel;

    public class Shipment
    {
        private readonly string _sender;
        private readonly string _receiver;
        private float _distance;
        private List<Parcel> _parcels = new List<Parcel>();
        private readonly DeliveryTariff _tariff;
        private string _courier;
        private ShipmentStatus _status;

        public Shipment(
        string sender,
        string receiver,
        float distance,
        DeliveryTariff tariff,
        string courier)
        {
            _sender = sender;
            _receiver = receiver;
            _distance = distance;
            _status = ShipmentStatus.Created;
            tariff = _tariff;
            courier = _courier;
        }

    }
}