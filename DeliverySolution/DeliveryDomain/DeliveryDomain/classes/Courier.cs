using DeliveryDomain.Enums;


namespace DeliveryDomain.Classes.Courier
{
    using DeliveryDomain.Classes.Shipment;
    public class Courier
    {
        private int _id;
        private string _name;

        private int _maxCapacityGramm { get; }
        private readonly List<Shipment> _activeShipments = new();

        public Courier(
            int id,
            string name,
            int maxCapacityGramm)
        {
            _id = id;
            _name = name;
            _maxCapacityGramm = maxCapacityGramm;
        }

    }

}