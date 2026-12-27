namespace DeliveryDomain.Classes.Parcel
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
}