namespace DeliveryDomain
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
        Delivered
        
    }


    public class Parcel
    {
        public string TrackingNumber;
        private int Gramm;

        public decimal Length;
        public decimal Width;
        public decimal Height;
        private decimal DeclaredValue;

        public ParcelCategory Category;

        public Parcel(
            string trackingNumber,
            decimal length,
            decimal width,
            decimal height,
            ParcelCategory category)
        {
            TrackingNumber = trackingNumber;
            Length = length;
            Width = width;
            Height = height;
            Category = category;
        }
    }

    public class Shipment
    {
        private string Sender; 
        private string Receiver;
        private string Distance;
        private List<Parcel> Parcels = new List<Parcel>();
        Tariff;          // Тариф
        private string Courier;
        public ShipmentStatus Status;
    }

}

