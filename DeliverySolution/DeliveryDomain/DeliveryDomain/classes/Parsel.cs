namespace DeliveryDomain.Classes.Parcel
{

    using DeliveryDomain.Enums;

    public class Parcel
    {
        private readonly string _trackingNumber;
        private readonly int _weightGrams;
        private readonly float _length;
        private readonly float _width;
        private readonly float _height;
        private readonly float _declaredValue;
        private readonly ParcelCategory _category;

        public Parcel(
            string trackingNumber,
            int weight,
            float length,
            float width,
            float height,
            float declaredValue,
            ParcelCategory category)
        {

            _trackingNumber = trackingNumber;
            _weightGrams = weight;
            _length = length;
            _width = width;
            _height = height;
            _declaredValue = declaredValue;
            _category = category;
        }
    }
}