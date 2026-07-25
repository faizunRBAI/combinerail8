output "instance_ip" {
  description = "Public Elastic IP of the web server"
  value       = aws_eip.web.public_ip
}
