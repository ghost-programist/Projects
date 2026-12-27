using DeliveryDomain.Enums;


namespace DeliveryDomain.Classes.Courier
{
    public class Courier
    {
        private int Id;
        private string Name;

        public int MaxCapacityGramm { get; }
        private readonly List<Shipment> _activeShipments = new();

        public Courier(
            int id,
            string name,
            int maxCapacityGramm)
        {
            Id = id;
            Name = name;
            MaxCapacityGramm = maxCapacityGramm;
        }

    }

}