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
}


namespace DeliveryDomain.Classes
{
    using DeliveryDomain.Enums;


    public class Parcel
    {
        public string TrackingNumber { get; }
        public int WeightGramm { get; }
        public float Length { get; }
        public float Width { get; }
        public float Height { get; }
        public float DeclaredValue { get; }
        public ParcelCategory Category { get; }

        public Parcel(
            string trackingNumber,
            int weight,
            float length,
            float width,
            float height,
            float declaredValue,
            ParcelCategory category)
        {

            TrackingNumber = trackingNumber;
            WeightGramm = weight;
            Length = length;
            Width = width;
            Height = height;
            DeclaredValue = declaredValue;
            Category = category;
        }
    }


    public class Shipment
    {
        private string Sender; 
        private string Receiver;
        private float Distance;
        private List<Parcel> Parcels = new List<Parcel>();
        //Tariff;
        private string Courier;
        public ShipmentStatus Status { get; }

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


